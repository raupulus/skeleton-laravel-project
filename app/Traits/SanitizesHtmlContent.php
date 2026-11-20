<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\HtmlSanitizerService;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait para sanear en servidor el contenido HTML enriquecido (RichEditor)
 * y bloques modulares antes de persistirlo en columnas JSONB traducibles.
 */
trait SanitizesHtmlContent
{
    /**
     * Registra el evento saving para limpiar etiquetas y atributos peligrosos (XSS).
     */
    public static function bootSanitizesHtmlContent(): void
    {
        static::saving(function (Model $model): void {
            if (! method_exists($model, 'getTranslations') || ! method_exists($model, 'setTranslations')) {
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
                    $sanitized[$locale] = HtmlSanitizerService::sanitizeValue($value);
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
        return HtmlSanitizerService::sanitizeValue($value);
    }

    /**
     * Sanea una cadena HTML mediante allowlist estricta (Symfony HtmlSanitizer).
     */
    public static function sanitizeHtmlString(string $html): string
    {
        return HtmlSanitizerService::sanitize($html);
    }
}
