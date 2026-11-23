<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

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
 * Página de gestión de tokens API para administradores en el panel /admin.
 * Permite emitir y revocar tokens personales incluyendo el alcance `content:write`.
 */
class ApiTokens extends Page
{
    protected static ?string $slug = 'api-tokens';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static ?int $navigationSort = 9;

    protected string $view = 'filament.panel.pages.api-tokens';

    public string $tokenName = '';

    /** @var list<string> */
    public array $selectedAbilities = [TokenAbility::ContentWrite->value];

    public ?string $plainTextToken = null;

    public ?int $tokenIdToDelete = null;

    /**
     * Solo administradores activos pueden acceder a esta página en /admin.
     */
    public static function canAccess(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_system');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.api_tokens_nav');
    }

    public function getTitle(): string
    {
        return __('filament.api_tokens');
    }

    /**
     * @return array<string, string>
     */
    #[Computed]
    public function availableAbilities(): array
    {
        return [
            TokenAbility::ContentRead->value => TokenAbility::ContentRead->label(),
            TokenAbility::ProfileRead->value => TokenAbility::ProfileRead->label(),
            TokenAbility::ContentWrite->value => TokenAbility::ContentWrite->label(),
        ];
    }

    /**
     * Crea un nuevo token personal para el administrador autenticado.
     */
    public function createToken(CreateUserTokenAction $createUserTokenAction): void
    {
        $user = auth()->user();
        if ($user === null || ! $user->isActiveAdmin()) {
            abort(403);
        }

        $allowedAbilities = TokenAbility::allowedPersonalValuesFor($user);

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
            $abilities = [TokenAbility::ContentWrite->value];
        }

        try {
            $token = $createUserTokenAction->execute(
                user: $user,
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
        $this->selectedAbilities = [TokenAbility::ContentWrite->value];

        Notification::make()->title(__('messages.api_tokens_created_notify'))->success()->send();
    }

    public function confirmDeleteToken(int $tokenId): void
    {
        $this->tokenIdToDelete = $tokenId;
        $this->dispatch('open-modal', id: 'confirm-delete-token');
    }

    public function cancelDeleteToken(): void
    {
        $this->tokenIdToDelete = null;
        $this->dispatch('close-modal', id: 'confirm-delete-token');
    }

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
     * @return Collection<int, PersonalAccessToken>
     */
    #[Computed]
    public function tokens(): Collection
    {
        return auth()->user()->tokens()->orderByDesc('created_at')->get();
    }
}
