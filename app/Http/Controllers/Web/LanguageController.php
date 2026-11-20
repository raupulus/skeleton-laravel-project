<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * Controlador para el cambio de idioma del sitio web.
 * Persiste el idioma seleccionado en la sesión del usuario.
 */
class LanguageController extends Controller
{
    /**
     * Cambia el idioma activo de la aplicación y redirige a la página anterior.
     * Solo acepta idiomas que estén en la lista de idiomas disponibles.
     *
     * @param  string  $locale  El código del idioma a establecer (ej: 'es', 'en')
     * @return RedirectResponse Redirección a la página de origen
     */
    public function switch(string $locale): RedirectResponse
    {
        if (! in_array($locale, config('locales.available', ['es', 'en']), true)) {
            abort(404);
        }

        session()->put('locale', $locale);
        app()->setLocale($locale);

        return redirect()->to($this->resolveSafeRedirectTarget())->withHeaders([
            'Content-Language' => app()->getLocale(),
        ]);
    }

    /**
     * Resuelve de forma segura la URL anterior dentro del mismo host y esquema HTTP/HTTPS,
     * bloqueando open redirects mediante //, /\ o dominios externos.
     */
    private function resolveSafeRedirectTarget(): string
    {
        $referer = trim((string) request()->headers->get('referer', ''));

        if ($referer === '' || str_contains($referer, '\\') || str_starts_with($referer, '//')) {
            return route('home');
        }

        if (str_starts_with($referer, '/')) {
            return $referer;
        }

        $parsed = parse_url($referer);
        if (! is_array($parsed) || empty($parsed['scheme']) || empty($parsed['host'])) {
            return route('home');
        }

        if (! in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
            return route('home');
        }

        if (strcasecmp($parsed['host'], request()->getHost()) !== 0) {
            return route('home');
        }

        return $referer;
    }
}
