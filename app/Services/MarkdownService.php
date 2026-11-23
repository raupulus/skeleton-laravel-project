<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Servicio para convertir contenido Markdown (GFM) a HTML seguro en tiempo de renderizado,
 * aplicando doble capa de defensa contra XSS (CommonMark seguro + Symfony HtmlSanitizer).
 */
class MarkdownService
{
    /**
     * Convierte una cadena Markdown en HTML seguro listo para renderizar en Blade.
     */
    public static function toSafeHtml(?string $markdown): string
    {
        if (! is_string($markdown) || trim($markdown) === '') {
            return '';
        }

        $trimmed = ltrim($markdown);

        // Retrocompatibilidad con secciones o entradas heredadas en HTML (<p>, <h2>, <ul>...):
        // CommonMark con html_input=strip eliminaría estos bloques, así que los saneamos con la allowlist HTML.
        if (preg_match('/^<(?:p|h[1-6]|ul|ol|blockquote|pre|div|section|article|table|figure)\b/i', $trimmed) === 1) {
            return HtmlSanitizerService::sanitize($markdown);
        }

        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 25,
        ]);

        return HtmlSanitizerService::sanitize($html);
    }
}
