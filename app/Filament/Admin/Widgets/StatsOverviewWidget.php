<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Models\Page;
use App\Models\Post;
use App\Models\SentEmail;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

/**
 * Widget de estadísticas generales del Dashboard Admin.
 * Muestra tarjetas con métricas cacheadas: usuarios activos, posts publicados,
 * páginas publicadas y emails enviados.
 */
class StatsOverviewWidget extends BaseWidget
{
    /** @var int Orden del widget en el dashboard */
    protected static ?int $sort = 1;

    /** Desactiva el polling automático cada 5s de Filament para evitar consultas innecesarias */
    protected ?string $pollingInterval = null;

    /**
     * Solo los administradores activos pueden ver este widget.
     */
    public static function canView(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    /**
     * Columnas responsivas para las 4 tarjetas de estadísticas.
     *
     * @return int|array<string, int>
     */
    protected function getColumns(): int|array
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 4,
        ];
    }

    /**
     * Define las tarjetas de estadísticas a mostrar.
     *
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $counts = Cache::remember('admin_stats_overview', 120, static fn (): array => [
            'active_users' => User::active()->count(),
            'published_posts' => Post::published()->count(),
            'published_pages' => Page::published()->count(),
            'sent_emails' => SentEmail::count(),
        ]);

        return [
            Stat::make(__('filament.active_users'), $counts['active_users'])
                ->description(__('filament.active_users_desc'))
                ->icon('heroicon-o-users')
                ->color('primary'),
            Stat::make(__('filament.published_posts'), $counts['published_posts'])
                ->description(__('filament.published_posts_desc'))
                ->icon('heroicon-o-newspaper')
                ->color('success'),
            Stat::make(__('filament.published_pages'), $counts['published_pages'])
                ->description(__('filament.published_pages_desc'))
                ->icon('heroicon-o-document-text')
                ->color('info'),
            Stat::make(__('filament.sent_emails_count'), $counts['sent_emails'])
                ->description(__('filament.sent_emails_desc'))
                ->icon('heroicon-o-envelope')
                ->color('warning'),
        ];
    }
}
