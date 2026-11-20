<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Services\LlmsTxtService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Página de acción para regenerar el índice public/llms.txt desde el panel admin.
 */
class RegenerateLlmsTxt extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.admin.pages.regenerate-llms-txt';

    /**
     * Solo los administradores activos pueden acceder a esta acción del sistema.
     */
    public static function canAccess(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    /**
     * Devuelve el grupo de navegación traducido.
     */
    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_actions');
    }

    /**
     * Devuelve el label de navegación traducido.
     */
    public static function getNavigationLabel(): string
    {
        return __('filament.regenerate_llms_txt');
    }

    /**
     * Devuelve el título de la página traducido.
     */
    public function getTitle(): string
    {
        return __('filament.regenerate_llms_txt');
    }

    /**
     * Acción principal del header con modal de confirmación e inyección de LlmsTxtService.
     *
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('regenerate')
                ->label(__('filament.regenerate_llms_txt'))
                ->icon('heroicon-o-arrow-path')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading(__('filament.regenerate_llms_txt'))
                ->modalDescription(__('filament.regenerate_llms_txt_confirm'))
                ->modalSubmitActionLabel(__('filament.confirm'))
                ->action(function (LlmsTxtService $llmsTxtService): void {
                    try {
                        $llmsTxtService->generate();
                        Notification::make()
                            ->title(__('filament.regenerate_llms_txt_success'))
                            ->body(__('filament.regenerate_llms_txt_success_body'))
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        report($e);
                        Notification::make()
                            ->title(__('filament.action_failed'))
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
