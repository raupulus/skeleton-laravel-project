<?php

declare(strict_types=1);

namespace App\Filament\Panel\Widgets;

use App\Models\User;
use Filament\Widgets\Widget;

/**
 * Cabecera de bienvenida a ancho completo para el Dashboard del Panel de Usuario.
 * Muestra avatar, estado de cuenta/verificación, antigüedad y accesos rápidos.
 */
class WelcomeWidget extends Widget
{
    /** @var int Orden del widget en el dashboard */
    protected static ?int $sort = 1;

    /** @var int|string|array<string, int|null> Ancho completo para evitar cortes de texto */
    protected int|string|array $columnSpan = 'full';

    /** @var view-string Vista Blade asociada al widget */
    protected string $view = 'filament.panel.widgets.welcome-widget';

    /**
     * Datos que se pasan a la vista del widget.
     *
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();

        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(static fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        return [
            'userName' => $user->name,
            'userEmail' => $user->email,
            'avatarUrl' => $user->avatar_url,
            'initials' => $initials ?: 'U',
            'roleLabel' => $user->role->label(),
            'isVerified' => $user->hasVerifiedEmail(),
            'memberSince' => format_date($user->created_at, 'd/m/Y'),
        ];
    }
}
