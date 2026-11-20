<?php

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Trait para gestionar campos SEO en modelos de contenido.
 * Proporciona métodos helper que obtienen el valor SEO del idioma actual
 * con fallbacks jerárquicos: SEO field → title/excerpt → string vacío.
 */
trait HasSeo
{
    /**
     * Obtiene el título SEO optimizado para el idioma actual.
     * Prioridad: seo_title → title → string vacío.
     *
     * @return string El título SEO o el título del modelo como fallback
     */
    public function getSeoTitleText(): string
    {
        $seoTitle = $this->seo_title;

        // Si es array de traducciones, obtener el idioma actual
        if (is_array($seoTitle)) {
            $seoTitle = $seoTitle[app()->getLocale()] ?? $seoTitle[config('app.fallback_locale')] ?? '';
        }

        // Si el seo_title está vacío, usar el título del modelo
        if (! empty($seoTitle)) {
            return $seoTitle;
        }

        $title = $this->title;
        if (is_array($title)) {
            return $title[app()->getLocale()] ?? $title[config('app.fallback_locale')] ?? '';
        }

        return $title ?? '';
    }

    /**
     * Obtiene la descripción SEO optimizada para el idioma actual.
     * Prioridad: seo_description → excerpt → string vacío.
     *
     * @return string La descripción SEO o el extracto del modelo como fallback
     */
    public function getSeoDescriptionText(): string
    {
        $seoDesc = $this->seo_description;

        if (is_array($seoDesc)) {
            $seoDesc = $seoDesc[app()->getLocale()] ?? $seoDesc[config('app.fallback_locale')] ?? '';
        }

        if (! empty($seoDesc)) {
            return $seoDesc;
        }

        // Fallback al excerpt si existe en el modelo
        if (isset($this->excerpt)) {
            $excerpt = $this->excerpt;
            if (is_array($excerpt)) {
                $excerpt = $excerpt[app()->getLocale()] ?? $excerpt[config('app.fallback_locale')] ?? '';
            }

            if (! empty($excerpt)) {
                return $excerpt;
            }
        }

        // Último fallback: primeros 155 caracteres del contenido sin etiquetas HTML (soporta bloques modulares)
        if (isset($this->content)) {
            $content = $this->content;
            if (is_array($content)) {
                if (array_is_list($content)) {
                    $content = collect($content)
                        ->map(fn (mixed $block): string => is_array($block) ? (string) ($block['data']['content'] ?? $block['data']['body'] ?? $block['data']['text'] ?? '') : '')
                        ->filter()
                        ->implode(' ');
                } else {
                    $content = $content[app()->getLocale()] ?? $content[config('app.fallback_locale')] ?? '';
                }
            }

            if (! empty($content)) {
                $plain = html_entity_decode(strip_tags((string) $content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $plain = trim((string) preg_replace('/\s+/u', ' ', $plain));

                return Str::limit($plain, 155);
            }
        }

        return '';
    }

    /**
     * Obtiene las keywords SEO para el idioma actual.
     * Devuelve string vacío si no hay keywords definidas.
     *
     * @return string Las keywords SEO o string vacío
     */
    public function getSeoKeywordsText(): string
    {
        $keywords = $this->seo_keywords;

        if (is_array($keywords)) {
            return $keywords[app()->getLocale()] ?? $keywords[config('app.fallback_locale')] ?? '';
        }

        return $keywords ?? '';
    }
}
