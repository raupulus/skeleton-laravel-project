<?php

namespace App\Filament\Admin\Pages;

use App\Actions\ResolveLogFileAction;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Computed;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Página para visualizar y descargar los logs de Laravel desde el panel admin.
 */
class ViewLogs extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-magnifying-glass';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.admin.pages.view-logs';

    public ?string $selectedLog = null;

    public ?string $logContent = null;

    public bool $logTruncated = false;

    /**
     * Solo los administradores activos pueden acceder a la página de logs.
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
        return __('filament.view_logs');
    }

    /**
     * Devuelve el título de la página traducido.
     */
    public function getTitle(): string
    {
        return __('filament.view_logs');
    }

    /**
     * Devuelve la lista de archivos de log ordenados por fecha descendente.
     */
    #[Computed]
    public function logFiles(): Collection
    {
        $logPath = storage_path('logs');

        if (! File::isDirectory($logPath)) {
            return collect();
        }

        return collect(File::files($logPath))
            ->filter(fn ($file) => $file->getExtension() === 'log')
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values()
            ->map(fn ($file) => [
                'name' => $file->getFilename(),
                'size' => ResolveLogFileAction::formatBytes($file->getSize()),
                'modified' => date('d/m/Y H:i:s', $file->getMTime()),
            ]);
    }

    /**
     * Carga las últimas 500 líneas de un archivo de log de forma eficiente en memoria.
     */
    public function viewLog(string $filename): void
    {
        $resolver = app(ResolveLogFileAction::class);

        try {
            $realPath = $resolver->resolve($filename);
            $tail = $resolver->readTail($realPath, 500);

            $this->selectedLog = basename($realPath);
            $this->logContent = $tail['content'];
            $this->logTruncated = $tail['truncated'];
            $this->dispatch('open-modal', id: 'view-log-modal');
        } catch (HttpException) {
            Notification::make()->title(__('filament.view_logs_not_found'))->danger()->send();
        } catch (\Throwable $e) {
            report($e);
            Notification::make()->title(__('filament.action_failed'))->danger()->send();
        }
    }

    /**
     * Descarga un archivo de log usando streamDownload (compatible con Livewire).
     */
    public function downloadLog(string $filename): ?StreamedResponse
    {
        $resolver = app(ResolveLogFileAction::class);

        try {
            $realPath = $resolver->resolve($filename);
        } catch (HttpException) {
            Notification::make()->title(__('filament.view_logs_not_found'))->danger()->send();

            return null;
        }

        return response()->streamDownload(function () use ($realPath) {
            $stream = fopen($realPath, 'rb');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, basename($realPath));
    }

    /**
     * Cierra el modal del log.
     */
    public function closeLogModal(): void
    {
        $this->selectedLog = null;
        $this->logContent = null;
        $this->logTruncated = false;
        $this->dispatch('close-modal', id: 'view-log-modal');
    }
}
