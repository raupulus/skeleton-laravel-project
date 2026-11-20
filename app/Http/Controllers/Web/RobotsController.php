<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * Genera dinámicamente el archivo /robots.txt adaptando Sitemap al APP_URL activo.
 */
class RobotsController extends Controller
{
    /**
     * Devuelve el contenido plano de robots.txt con UTF-8 y directivas de rastreo actualizadas.
     */
    public function index(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /panel',
            'Disallow: /api/',
            'Disallow: /lang/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /docs',
            '',
            'Sitemap: '.url('sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
