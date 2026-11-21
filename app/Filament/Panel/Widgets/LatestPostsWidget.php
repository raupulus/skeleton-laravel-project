<?php

declare(strict_types=1);

namespace App\Filament\Panel\Widgets;

use App\Models\Post;
use Filament\Widgets\Widget;

/**
 * Widget con los últimos artículos publicados en el blog público.
 */
class LatestPostsWidget extends Widget
{
    protected static ?int $sort = 4;

    /** @var int|string|array<string, int|null> Media columna en escritorio, ancho completo en pantallas estrechas */
    protected int|string|array $columnSpan = ['default' => 2, 'lg' => 1];

    /** @var view-string Vista Blade asociada al widget */
    protected string $view = 'filament.panel.widgets.latest-posts-widget';

    /**
     * Obtiene los 4 posts publicados y activos más recientes con sus categorías.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'posts' => Post::publishedAndActive()
                ->with('categories:id,slug,name')
                ->orderByDesc('published_at')
                ->limit(4)
                ->get(),
        ];
    }
}
