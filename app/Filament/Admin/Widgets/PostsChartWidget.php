<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Widget de gráfico de barras que muestra los posts creados por mes
 * durante los últimos 6 meses en el Dashboard Admin.
 */
class PostsChartWidget extends ChartWidget
{
    /** @var int Orden del widget en el dashboard */
    protected static ?int $sort = 2;

    /** @var int|string|array<string, int|null> Ancho completo del widget para evitar colapso en móvil/tablet */
    protected int|string|array $columnSpan = 'full';

    /** Altura máxima del lienzo Chart.js para mantener la proporción visual (<= 340px total en tarjeta) */
    protected ?string $maxHeight = '220px';

    /** Desactiva el polling automático cada 5s de Filament */
    protected ?string $pollingInterval = null;

    /**
     * Solo los administradores activos pueden ver este widget.
     */
    public static function canView(): bool
    {
        return auth()->user()?->isActiveAdmin() ?? false;
    }

    /**
     * Devuelve el heading traducido del gráfico.
     */
    public function getHeading(): ?string
    {
        return __('filament.posts_by_month');
    }

    /**
     * Devuelve los datos para el gráfico de barras agregando en SQL y cacheando el resultado.
     *
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $baseMonth = Carbon::now()->startOfMonth();
        $startDate = $baseMonth->copy()->subMonths(5);

        $postsByMonth = Cache::remember('admin_posts_chart_6m', 120, static function () use ($startDate): array {
            $driver = DB::connection()->getDriverName();
            $monthExpr = $driver === 'pgsql'
                ? "TO_CHAR(created_at, 'YYYY-MM')"
                : "strftime('%Y-%m', created_at)";

            return Post::query()
                ->where('created_at', '>=', $startDate)
                ->selectRaw("{$monthExpr} as month_key, COUNT(*) as total")
                ->groupBy('month_key')
                ->pluck('total', 'month_key')
                ->map(static fn (mixed $count): int => (int) $count)
                ->all();
        });

        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = $baseMonth->copy()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');
            $counts[] = $postsByMonth[$date->format('Y-m')] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => __('filament.posts'),
                    'data' => $counts,
                    'backgroundColor' => 'rgba(99, 102, 241, 0.5)',
                    'borderColor' => 'rgb(99, 102, 241)',
                ],
            ],
            'labels' => $months,
        ];
    }

    /**
     * Tipo de gráfico a renderizar.
     */
    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * Configura opciones de Chart.js manteniendo la altura contenida en pantallas anchas.
     *
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
        ];
    }
}
