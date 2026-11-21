<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Services\LlmsTxtService;
use App\Services\SitemapService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * Página centralizada de comandos y acciones de mantenimiento del panel admin.
 * Agrupa Limpiar Caché, Regenerar Sitemap y Regenerar llms.txt en tarjetas ejecutables.
 */
class SystemCommands extends Page
{
    protected static ?string $slug = 'commands';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-command-line';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.admin.pages.system-commands';

    /**
     * Solo administradores activos pueden acceder a los comandos del sistema.
     */
    public static function canAccess(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    public static function getNavigationGroup(): ?string
    {
        return __('filament.nav_actions');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.system_commands');
    }

    public function getTitle(): string
    {
        return __('filament.system_commands');
    }

    /**
     * Datos de estado actual de los archivos generados para mostrar en las tarjetas.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $sitemapPath = public_path('sitemap.xml');
        $llmsPath = public_path('llms.txt');

        return [
            'sitemapLastModified' => File::exists($sitemapPath)
                ? format_date(File::lastModified($sitemapPath), 'd/m/Y H:i')
                : null,
            'llmsLastModified' => File::exists($llmsPath)
                ? format_date(File::lastModified($llmsPath), 'd/m/Y H:i')
                : null,
        ];
    }

    /**
     * Acción para limpiar cachés de Laravel sin rotar APP_KEY ni lanzar procesos externos.
     */
    public function clearCacheAction(): Action
    {
        return Action::make('clearCache')
            ->label(__('filament.clear_cache'))
            ->icon('heroicon-o-trash')
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading(__('filament.clear_cache'))
            ->modalDescription(__('filament.clear_cache_confirm'))
            ->action(function (): void {
                try {
                    Artisan::call('optimize:clear');
                    Artisan::call('cache:clear');

                    Notification::make()
                        ->title(__('filament.clear_cache_success'))
                        ->body(__('filament.clear_cache_success_body'))
                        ->success()
                        ->send();
                } catch (Throwable $e) {
                    report($e);

                    Notification::make()
                        ->title(__('filament.action_failed'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    /**
     * Acción para regenerar atómicamente public/sitemap.xml.
     */
    public function regenerateSitemapAction(): Action
    {
        return Action::make('regenerateSitemap')
            ->label(__('filament.regenerate_sitemap'))
            ->icon('heroicon-o-globe-alt')
            ->color('primary')
            ->requiresConfirmation()
            ->modalHeading(__('filament.regenerate_sitemap'))
            ->modalDescription(__('filament.regenerate_sitemap_confirm'))
            ->action(function (SitemapService $sitemapService): void {
                try {
                    $sitemapService->generate();

                    Notification::make()
                        ->title(__('filament.regenerate_sitemap_success'))
                        ->body(__('filament.regenerate_sitemap_success_body'))
                        ->success()
                        ->send();
                } catch (Throwable $e) {
                    report($e);

                    Notification::make()
                        ->title(__('filament.action_failed'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    /**
     * Acción para regenerar atómicamente public/llms.txt.
     */
    public function regenerateLlmsTxtAction(): Action
    {
        return Action::make('regenerateLlmsTxt')
            ->label(__('filament.regenerate_llms_txt'))
            ->icon('heroicon-o-document-text')
            ->color('info')
            ->requiresConfirmation()
            ->modalHeading(__('filament.regenerate_llms_txt'))
            ->modalDescription(__('filament.regenerate_llms_txt_confirm'))
            ->action(function (LlmsTxtService $llmsTxtService): void {
                try {
                    $llmsTxtService->generate();

                    Notification::make()
                        ->title(__('filament.regenerate_llms_txt_success'))
                        ->body(__('filament.regenerate_llms_txt_success_body'))
                        ->success()
                        ->send();
                } catch (Throwable $e) {
                    report($e);

                    Notification::make()
                        ->title(__('filament.action_failed'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }
}
