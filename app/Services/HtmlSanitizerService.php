<?php

declare(strict_types=1);

namespace App\Services;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Servicio centralizado para sanear cadenas HTML y bloques modulares mediante allowlist estricta.
 */
class HtmlSanitizerService
{
    private static ?HtmlSanitizer $htmlSanitizer = null;

    /**
     * Sanea recursivamente cadenas HTML o estructuras de bloques modulares.
     */
    public static function sanitizeValue(mixed $value): mixed
    {
        if (is_string($value)) {
            return self::sanitize($value);
        }

        if (is_array($value)) {
            return array_map(static fn (mixed $item): mixed => self::sanitizeValue($item), $value);
        }

        return $value;
    }

    /**
     * Sanea una cadena HTML mediante allowlist estricta (Symfony HtmlSanitizer),
     * bloqueando scripts, eventos inline, SVG ejecutables y esquemas peligrosos.
     */
    public static function sanitize(string $html): string
    {
        if ($html === '') {
            return '';
        }

        // Silencia avisos del tokenizador HTML5 de PHP 8.5 (\Dom\HTMLDocument) ante HTML malformado (p. ej. <img/onerror=...>)
        set_error_handler(static fn (): bool => true, E_WARNING);

        try {
            $sanitized = self::htmlSanitizer()->sanitize($html);
        } finally {
            restore_error_handler();
        }

        return self::enforceSafeBlankTargetLinks($sanitized);
    }

    /**
     * Garantiza rel="noopener noreferrer" en cualquier enlace con target="_blank".
     */
    private static function enforceSafeBlankTargetLinks(string $html): string
    {
        if (! str_contains($html, '_blank')) {
            return $html;
        }

        return (string) preg_replace_callback(
            '/<a\b([^>]*\btarget\s*=\s*(["\']?)_blank\2[^>]*)>/i',
            static function (array $matches): string {
                $attrs = $matches[1];

                if (preg_match('/\brel\s*=\s*(["\'])(.*?)\1/i', $attrs, $relMatch)) {
                    $tokens = preg_split('/\s+/', trim($relMatch[2])) ?: [];
                    $tokens = array_values(array_unique(array_filter(array_merge($tokens, ['noopener', 'noreferrer']))));
                    $attrs = (string) preg_replace(
                        '/\brel\s*=\s*(["\'])(.*?)\1/i',
                        'rel="'.implode(' ', $tokens).'"',
                        $attrs,
                        1
                    );
                } else {
                    $attrs .= ' rel="noopener noreferrer"';
                }

                return '<a'.$attrs.'>';
            },
            $html
        );
    }

    /**
     * Devuelve la instancia singleton del sanitizador HTML configurado por allowlist.
     */
    private static function htmlSanitizer(): HtmlSanitizer
    {
        if (self::$htmlSanitizer === null) {
            $config = (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowMediaSchemes(['http', 'https'])
                ->allowAttribute('class', '*')
                ->allowAttribute('target', 'a')
                ->allowAttribute('rel', 'a');

            self::$htmlSanitizer = new HtmlSanitizer($config);
        }

        return self::$htmlSanitizer;
    }
}
