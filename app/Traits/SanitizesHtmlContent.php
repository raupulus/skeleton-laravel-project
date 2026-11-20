<?php

declare(strict_types=1);

namespace App\Traits;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Trait para sanear en servidor el contenido HTML enriquecido (RichEditor)
 * y bloques modulares antes de persistirlos en columnas JSONB traducibles.
 */
trait SanitizesHtmlContent
{
    private static ?HtmlSanitizer $htmlSanitizer = null;

    /**
     * Registra el evento saving para limpiar etiquetas y atributos peligrosos (XSS).
     */
    public static function bootSanitizesHtmlContent(): void
    {
        static::saving(function ($model): void {
            if (! method_exists($model, 'getTranslations')) {
                return;
            }

            foreach (['content'] as $field) {
                if (! $model->isDirty($field)) {
                    continue;
                }

                $translations = $model->getTranslations($field);
                if (empty($translations)) {
                    continue;
                }

                $sanitized = [];
                foreach ($translations as $locale => $value) {
                    $sanitized[$locale] = static::sanitizeValue($value);
                }

                $model->setTranslations($field, $sanitized);
            }
        });
    }

    /**
     * Sanea recursivamente cadenas HTML o estructuras de bloques modulares.
     */
    public static function sanitizeValue(mixed $value): mixed
    {
        if (is_string($value)) {
            return static::sanitizeHtmlString($value);
        }

        if (is_array($value)) {
            return array_map(static fn (mixed $item): mixed => static::sanitizeValue($item), $value);
        }

        return $value;
    }

    /**
     * Sanea una cadena HTML mediante allowlist estricta (Symfony HtmlSanitizer),
     * bloqueando scripts, eventos inline, SVG ejecutables y esquemas peligrosos.
     */
    public static function sanitizeHtmlString(string $html): string
    {
        if ($html === '') {
            return '';
        }

        return static::htmlSanitizer()->sanitize($html);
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
