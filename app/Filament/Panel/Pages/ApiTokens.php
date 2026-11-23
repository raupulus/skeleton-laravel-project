<?php

declare(strict_types=1);

namespace App\Filament\Panel\Pages;

use App\Actions\CreateUserTokenAction;
use App\Enums\TokenAbility;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Livewire\Attributes\Computed;

/**
 * Página de gestión de tokens API del usuario autenticado en el panel de usuario.
 */
class ApiTokens extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.panel.pages.api-tokens';

    public string $tokenName = '';

    /** @var list<string> */
    public array $selectedAbilities = [TokenAbility::ContentRead->value];

    public ?string $plainTextToken = null;

    public ?int $tokenIdToDelete = null;

    /**
     * Devuelve el label de navegación traducido.
     */
    public static function getNavigationLabel(): string
    {
        return __('filament.api_tokens_nav');
    }

    /**
     * Devuelve el título de la página traducido.
     */
    public function getTitle(): string
    {
        return __('filament.api_tokens');
    }

    /**
     * Devuelve las opciones seguras de alcances seleccionables para tokens personales.
     *
     * @return array<string, string>
     */
    #[Computed]
    public function availableAbilities(): array
    {
        $abilities = [
            TokenAbility::ContentRead->value => TokenAbility::ContentRead->label(),
            TokenAbility::ProfileRead->value => TokenAbility::ProfileRead->label(),
        ];

        if (auth()->user()?->isActiveAdmin()) {
            $abilities[TokenAbility::ContentWrite->value] = TokenAbility::ContentWrite->label();
        }

        return $abilities;
    }

    /**
     * Crea un nuevo token de API con alcances acotados para el usuario autenticado.
     */
    public function createToken(CreateUserTokenAction $createUserTokenAction): void
    {
        $allowedAbilities = TokenAbility::allowedPersonalValuesFor(auth()->user());

        $this->validate([
            'tokenName' => ['required', 'string', 'max:255'],
            'selectedAbilities' => ['required', 'array', 'min:1'],
            'selectedAbilities.*' => ['string', Rule::in($allowedAbilities)],
        ], [
            'tokenName.required' => __('messages.validation_token_name_required'),
            'tokenName.max' => __('messages.validation_token_name_max'),
        ]);

        $abilities = array_values(array_intersect($this->selectedAbilities, $allowedAbilities));
        if ($abilities === []) {
            $abilities = [TokenAbility::ContentRead->value];
        }

        try {
            $token = $createUserTokenAction->execute(
                user: auth()->user(),
                name: $this->tokenName,
                abilities: $abilities,
            );
        } catch (ValidationException $e) {
            Notification::make()
                ->title($e->validator->errors()->first() ?: __('messages.api_token_limit_reached', ['max' => CreateUserTokenAction::DEFAULT_MAX_TOKENS]))
                ->danger()
                ->send();

            return;
        }

        $this->plainTextToken = $token->plainTextToken;
        $this->tokenName = '';
        $this->selectedAbilities = [TokenAbility::ContentRead->value];

        Notification::make()->title(__('messages.api_tokens_created_notify'))->success()->send();
    }

    /**
     * Abre el modal Filament de confirmación para revocar el token seleccionado.
     */
    public function confirmDeleteToken(int $tokenId): void
    {
        $this->tokenIdToDelete = $tokenId;
        $this->dispatch('open-modal', id: 'confirm-delete-token');
    }

    /**
     * Cancela la revocación del token y cierra el modal.
     */
    public function cancelDeleteToken(): void
    {
        $this->tokenIdToDelete = null;
        $this->dispatch('close-modal', id: 'confirm-delete-token');
    }

    /**
     * Elimina un token de API propio por su ID o usando el confirmado en el modal.
     */
    public function deleteToken(?int $tokenId = null): void
    {
        $targetId = $tokenId ?? $this->tokenIdToDelete;
        if ($targetId === null) {
            return;
        }

        auth()->user()->tokens()->where('id', $targetId)->delete();
        $this->plainTextToken = null;
        $this->tokenIdToDelete = null;
        $this->dispatch('close-modal', id: 'confirm-delete-token');

        Notification::make()->title(__('messages.api_tokens_deleted_notify'))->success()->send();
    }

    /**
     * Devuelve todos los tokens del usuario autenticado ordenados por fecha de creación.
     *
     * @return Collection<int, PersonalAccessToken>
     */
    #[Computed]
    public function tokens(): Collection
    {
        return auth()->user()->tokens()->orderByDesc('created_at')->get();
    }
}
