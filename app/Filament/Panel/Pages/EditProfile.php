<?php

declare(strict_types=1);

namespace App\Filament\Panel\Pages;

use App\Enums\Role;
use App\Filament\Components\ImageCropField;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Livewire\Features\SupportRedirects\Redirector;

/**
 * Página de edición de perfil del usuario autenticado en el panel de usuario.
 *
 * @property-read Schema $form
 */
class EditProfile extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.panel.pages.edit-profile';

    public ?array $data = [];

    public string $deletePassword = '';

    public static function getNavigationLabel(): string
    {
        return __('filament.my_profile');
    }

    public function getTitle(): string
    {
        return __('filament.my_profile');
    }

    public function mount(): void
    {
        $user = auth()->user();

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => array_key_exists('avatar', $user->getAttributes()) ? $user->avatar : null,
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make(__('filament.profile_section_personal'))
                ->description(__('filament.profile_section_personal_desc'))
                ->icon('heroicon-o-user')
                ->columns(['default' => 1, 'lg' => 2])
                ->schema([
                    ImageCropField::make4x3('avatar', 'avatars')
                        ->columnSpanFull(),

                    TextInput::make('name')
                        ->label(__('filament.name'))
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label(__('filament.email'))
                        ->email()
                        ->disabled()
                        ->helperText(__('messages.profile_email_helper')),
                ]),

            Section::make(__('filament.profile_section_security'))
                ->description(__('filament.profile_section_security_desc'))
                ->icon('heroicon-o-lock-closed')
                ->columns(['default' => 1, 'lg' => 2])
                ->schema([
                    TextInput::make('current_password')
                        ->label(__('filament.current_password'))
                        ->password()
                        ->revealable()
                        ->maxLength(128)
                        ->rule('current_password')
                        ->requiredWith('password')
                        ->dehydrated(false)
                        ->columnSpanFull(),

                    TextInput::make('password')
                        ->label(__('filament.password'))
                        ->password()
                        ->revealable()
                        ->maxLength(128)
                        ->rule(Password::defaults())
                        ->confirmed()
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->helperText(__('messages.profile_password_helper')),

                    TextInput::make('password_confirmation')
                        ->label(__('filament.password_confirmation'))
                        ->password()
                        ->revealable()
                        ->maxLength(128)
                        ->dehydrated(false),
                ]),
        ])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        /** @var User $user */
        $user = auth()->user();

        $user->name = $data['name'];
        $user->avatar = $data['avatar'] ?? null;

        $passwordChanged = ! empty($data['password']);
        if ($passwordChanged) {
            // El cast 'hashed' del modelo User realiza el hash automáticamente
            $user->password = $data['password'];
        }

        DB::transaction(function () use ($user, $passwordChanged): void {
            $user->save();

            if ($passwordChanged) {
                $user->tokens()->delete();
            }
        });

        $this->form->fill([
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'current_password' => null,
            'password' => null,
            'password_confirmation' => null,
        ]);

        Notification::make()->title(__('messages.profile_updated'))->success()->send();
    }

    /**
     * Abre el modal de confirmación para eliminar la cuenta propia.
     */
    public function openDeleteAccountModal(): void
    {
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
        $this->dispatch('open-modal', id: 'confirm-delete-account');
    }

    /**
     * Cierra el modal de eliminación de cuenta.
     */
    public function cancelDeleteAccount(): void
    {
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
        $this->dispatch('close-modal', id: 'confirm-delete-account');
    }

    /**
     * Desactiva y elimina lógicamente la cuenta del usuario autenticado tras verificar su contraseña.
     */
    public function deleteAccount(): RedirectResponse|Redirector|null
    {
        $this->validate([
            'deletePassword' => ['required', 'string', 'current_password'],
        ]);

        /** @var User $user */
        $user = auth()->user();

        // Impedir que el sistema quede sin ningún SuperAdmin activo
        if ($user->isSuperAdmin()) {
            $otherActiveSuperAdmins = User::query()
                ->where('role', Role::SuperAdmin)
                ->where('is_active', true)
                ->whereKeyNot($user->getKey())
                ->count();

            if ($otherActiveSuperAdmins === 0) {
                Notification::make()
                    ->title(__('filament.profile_delete_last_superadmin'))
                    ->danger()
                    ->send();

                $this->cancelDeleteAccount();

                return null;
            }
        }

        DB::transaction(static function () use ($user): void {
            $user->tokens()->delete();
            $user->is_active = false;
            $user->save();
            $user->delete();
        });

        Auth::guard('web')->logout();

        if (request()->hasSession()) {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        session()->flash('success', __('filament.profile_delete_account_success'));

        return redirect()->route('home');
    }
}
