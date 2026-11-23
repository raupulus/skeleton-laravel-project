<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\HtmlSanitizerService;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait para proteger campos de contenido antes de persistirlos en columnas JSONB traducibles.
 * Cuando el contenido es un array de bloques modulares, sanea recursivamente su HTML;
 * cuando es una cadena Markdown, la preserva intacta eliminando únicamente bytes NUL.
 */
trait SanitizesHtmlContent
{
    /**
     * Registra el evento saving para sanear bloques modulares o limpiar bytes NUL en Markdown.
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
                    if (is_array($value)) {
                        $sanitized[$locale] = HtmlSanitizerService::sanitizeValue($value);
                    } elseif (is_string($value)) {
                        $sanitized[$locale] = str_replace("\0", '', $value);
                    } else {
                        $sanitized[$locale] = $value;
                    }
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
