<?php

declare(strict_types=1);

namespace App\Filament\Panel\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

/**
 * Widget con los últimos tokens API creados por el usuario autenticado.
 */
class RecentApiTokensWidget extends Widget
{
    protected static ?int $sort = 3;

    /** @var int|string|array<string, int|null> Media columna en escritorio, ancho completo en pantallas estrechas */
    protected int|string|array $columnSpan = ['default' => 2, 'lg' => 1];

    /** @var view-string Vista Blade asociada al widget */
    protected string $view = 'filament.panel.widgets.recent-api-tokens-widget';

    /**
     * Datos de los 5 tokens más recientes del usuario.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();

        return [
            'tokens' => $user->tokens()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(),
        ];
    }
}
