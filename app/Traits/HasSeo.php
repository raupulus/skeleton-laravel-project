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
     * Prioridad: seo_title -> title -> string vacío.
     */
    public function getSeoTitleText(): string
    {
        $seoTitle = $this->resolveSeoText($this->getAttribute('seo_title'));
        if ($seoTitle !== '') {
            return $seoTitle;
        }

        return $this->resolveSeoText($this->getAttribute('title'));
    }

    /**
     * Obtiene la descripción SEO optimizada para el idioma actual.
     * Prioridad: seo_description -> excerpt -> primeros 155 caracteres de content -> string vacío.
     */
    public function getSeoDescriptionText(): string
    {
        $seoDesc = $this->resolveSeoText($this->getAttribute('seo_description'));
        if ($seoDesc !== '') {
            return $seoDesc;
        }

        $excerpt = $this->resolveSeoText($this->getAttribute('excerpt'));
        if ($excerpt !== '') {
            return $excerpt;
        }

        $content = $this->resolveSeoText($this->getAttribute('content'));
        if ($content !== '') {
            $plain = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));

            return Str::limit($plain, 155);
        }

        return '';
    }

    /**
     * Obtiene las keywords SEO para el idioma actual.
     */
    public function getSeoKeywordsText(): string
    {
        return $this->resolveSeoText($this->getAttribute('seo_keywords'));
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
