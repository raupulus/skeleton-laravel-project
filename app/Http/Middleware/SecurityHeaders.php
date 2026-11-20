<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para añadir headers de seguridad HTTP a todas las respuestas.
 * Protege contra clickjacking, MIME sniffing y otros ataques comunes.
 */
class SecurityHeaders
{
    /**
     * Añade los headers de seguridad a la respuesta HTTP.
     *
     * @param  Request  $request  La petición HTTP entrante
     * @param  Closure  $next  El siguiente middleware a ejecutar
     * @return Response La respuesta HTTP con headers de seguridad
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('Content-Security-Policy-Report-Only', $this->buildContentSecurityPolicy());

        if (app()->isProduction() && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Construye la política CSP en modo Report-Only compatible con Vite, Livewire, Filament y reCAPTCHA.
     */
    private function buildContentSecurityPolicy(): string
    {
        $scriptSrc = ["'self'", "'unsafe-inline'", "'unsafe-eval'"];
        $frameSrc = ["'self'"];
        $connectSrc = ["'self'"];

        if (config('services.recaptcha.site_key') && config('services.recaptcha.secret_key')) {
            $scriptSrc[] = 'https://www.google.com/recaptcha/';
            $scriptSrc[] = 'https://www.gstatic.com/recaptcha/';
            $frameSrc[] = 'https://www.google.com/recaptcha/';
            $frameSrc[] = 'https://recaptcha.google.com/recaptcha/';
            $connectSrc[] = 'https://www.google.com/recaptcha/';
        }

        return implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "img-src 'self' data: blob:",
            "font-src 'self' data:",
            "style-src 'self' 'unsafe-inline'",
            'script-src '.implode(' ', $scriptSrc),
            'frame-src '.implode(' ', $frameSrc),
            'connect-src '.implode(' ', $connectSrc),
        ]);
    }
}
