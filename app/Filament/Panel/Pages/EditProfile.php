<?php

declare(strict_types=1);

namespace App\Filament\Panel\Pages;

use App\Filament\Components\ImageCropField;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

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
            ImageCropField::make4x3('avatar', 'avatars'),

            TextInput::make('name')
                ->label(__('filament.name'))
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label(__('filament.email'))
                ->email()
                ->disabled()
                ->helperText(__('messages.profile_email_helper')),

            TextInput::make('current_password')
                ->label(__('Current Password'))
                ->password()
                ->revealable()
                ->maxLength(128)
                ->rule('current_password')
                ->requiredWith('password')
                ->dehydrated(false),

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
        ])->columns(['default' => 1, 'lg' => 2])->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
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
}
