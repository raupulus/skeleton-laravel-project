<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Trait para gestionar campos SEO en modelos de contenido.
 * Proporciona métodos helper que obtienen el valor SEO del idioma actual
 * con fallbacks jerárquicos: SEO field -> title/excerpt -> contenido -> string vacío.
 */
trait HasSeo
{
    /**
     * Obtiene el título SEO optimizado para el idioma actual.
     * Prioridad: seo_title (idioma activo) -> title (idioma activo) -> fallback de idioma -> string vacío.
     */
    public function getSeoTitleText(): string
    {
        $seoTitle = $this->resolveLocalizedSeoField('seo_title', useFallback: false);
        if ($seoTitle !== '') {
            return $seoTitle;
        }

        $title = $this->resolveLocalizedSeoField('title', useFallback: false);
        if ($title !== '') {
            return $title;
        }

        $fallbackSeoTitle = $this->resolveLocalizedSeoField('seo_title', useFallback: true);
        if ($fallbackSeoTitle !== '') {
            return $fallbackSeoTitle;
        }

        return $this->resolveLocalizedSeoField('title', useFallback: true);
    }

    /**
     * Obtiene la descripción SEO optimizada para el idioma actual.
     * Prioridad: seo_description -> excerpt -> primeros 155 caracteres de content (primero idioma activo, luego fallback).
     */
    public function getSeoDescriptionText(): string
    {
        foreach ([false, true] as $useFallback) {
            $seoDesc = $this->resolveLocalizedSeoField('seo_description', $useFallback);
            if ($seoDesc !== '') {
                return $seoDesc;
            }

            $excerpt = $this->resolveLocalizedSeoField('excerpt', $useFallback);
            if ($excerpt !== '') {
                return $excerpt;
            }

            $content = $this->resolveLocalizedSeoField('content', $useFallback);
            if ($content !== '') {
                $plain = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));

                return Str::limit($plain, 155);
            }
        }

        return '';
    }

    /**
     * Obtiene las keywords SEO para el idioma actual.
     */
    public function getSeoKeywordsText(): string
    {
        $keywords = $this->resolveLocalizedSeoField('seo_keywords', useFallback: false);

        return $keywords !== '' ? $keywords : $this->resolveLocalizedSeoField('seo_keywords', useFallback: true);
    }

    /**
     * Resuelve un campo SEO controlando si se aplica el idioma fallback cuando el modelo es traducible.
     */
    private function resolveLocalizedSeoField(string $field, bool $useFallback): string
    {
        if ($this->isTranslatableAttribute($field)) {
            return $this->resolveSeoText($this->getTranslation($field, app()->getLocale(), $useFallback));
        }

        return $this->resolveSeoText($this->getAttribute($field));
    }

    /**
     * Resuelve de forma segura un valor textual desde string, traducciones por locale o bloques modulares.
     */
    private function resolveSeoText(mixed $value): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (! is_array($value)) {
            return '';
        }

        if (array_is_list($value)) {
            $parts = [];
            foreach ($value as $block) {
                if (is_array($block)) {
                    $text = $block['data']['content'] ?? $block['data']['body'] ?? $block['data']['text'] ?? null;
                    if (is_string($text) && $text !== '') {
                        $parts[] = $text;
                    }
                }
            }

            return implode(' ', $parts);
        }

        $localized = $value[app()->getLocale()] ?? $value[config('app.fallback_locale')] ?? '';

        return is_string($localized) ? $localized : '';
    }
}
