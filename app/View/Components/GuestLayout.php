<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente wrapper de layout para vistas públicas de autenticación.
 */
class GuestLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
    ) {}

    /**
     * Devuelve la vista que representa el componente.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
