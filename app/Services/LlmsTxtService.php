<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Servicio para la generación del archivo public/llms.txt siguiendo
 * la especificación oficial de llmstxt.org.
 *
 * Genera un índice Markdown estructurado con el resumen del sitio,
 * páginas principales, páginas dinámicas publicadas, artículos recientes
 * del blog, documentación técnica y enlaces opcionales.
 */
class LlmsTxtService
{
    /**
     * Slugs de páginas con ruta canónica dedicada o sección legal Optional.
     *
     * @var array<int, string>
     */
    private const EXCLUDED_DYNAMIC_SLUGS = [
        'about',
        'privacy',
        'cookies',
        'terms',
    ];

    /**
     * Número máximo de artículos recientes del blog incluidos en llms.txt.
     */
    private const MAX_RECENT_POSTS = 20;

    /**
     * Genera y guarda atómicamente el archivo llms.txt en la ruta indicada.
     *
     * @param  string|null  $targetPath  Ruta destino opcional (por defecto public/llms.txt).
     * @return string Ruta absoluta del archivo generado.
     */
    public function generate(?string $targetPath = null): string
    {
        $content = $this->buildContent();

        $resolvedPath = $targetPath ?: public_path('llms.txt');
        File::ensureDirectoryExists(dirname($resolvedPath));
        $tempPath = $resolvedPath.'.tmp.'.getmypid();

        file_put_contents($tempPath, $content);
        rename($tempPath, $resolvedPath);

        return $resolvedPath;
    }

    /**
     * Construye el contenido Markdown completo de llms.txt.
     *
     * @return string Contenido Markdown válido según llmstxt.org.
     */
    public function buildContent(): string
    {
        $locale = (string) config('app.locale', 'es');
        $availableLocales = (array) config('locales.available', ['es', 'en']);
        $localesList = implode(', ', array_map(static fn (mixed $item): string => '`'.(string) $item.'`', $availableLocales));

        $siteName = $this->resolveSiteName();
        $siteDescription = $this->resolveSiteDescription();

        $lines = [
            '# '.$siteName,
            '',
            '> '.$siteDescription,
            '',
            "Este sitio ofrece contenido público informativo, artículos de blog y documentación técnica de su API REST. El idioma principal es `{$locale}` (idiomas soportados: {$localesList}). Las áreas privadas (`/admin`, `/panel`) y endpoints privados de la API requieren autenticación y no están destinadas a indexación pública.",
            '',
            '## Páginas principales',
            '',
            '- [Inicio]('.url('/').'): Portada principal con carrusel destacado, secciones dinámicas y últimas novedades.',
            '- [Blog]('.route('blog.index').'): Listado paginado de artículos publicados con filtrado por categorías.',
            '- [Sobre nosotros]('.route('about').'): Información institucional sobre el proyecto y la organización.',
            '- [Contacto]('.route('contact').'): Formulario de contacto público.',
        ];

        $dynamicPages = $this->buildDynamicPagesSection($locale);
        if ($dynamicPages !== []) {
            $lines[] = '';
            $lines[] = '## Páginas de contenido';
            $lines[] = '';
            $lines = array_merge($lines, $dynamicPages);
        }

        $recentPosts = $this->buildRecentPostsSection($locale);
        if ($recentPosts !== []) {
            $lines[] = '';
            $lines[] = '## Artículos recientes del blog';
            $lines[] = '';
            $lines = array_merge($lines, $recentPosts);
        }

        $lines = array_merge($lines, [
            '',
            '## Documentación y recursos técnicos',
            '',
            '- [Documentación API REST]('.url('/docs').'): Referencia interactiva de los endpoints públicos y autenticados de la API v1.',
            '- [Sitemap XML]('.url('/sitemap.xml').'): Índice XML actualizado de todas las URLs públicas y sus variantes de idioma (`hreflang`).',
            '',
            '## Optional',
            '',
            '- [Política de privacidad]('.route('privacy').'): Información sobre el tratamiento y protección de datos personales.',
            '- [Política de cookies]('.route('cookies').'): Detalle sobre el uso de cookies en la plataforma.',
            '- [Términos y condiciones]('.route('terms').'): Condiciones generales de uso de la plataforma.',
            '',
        ]);

        return implode("\n", $lines);
    }

    /**
     * Obtiene el nombre del sitio desde la configuración dinámica o config/app.php.
     */
    private function resolveSiteName(): string
    {
        $configured = function_exists('setting') ? setting('site_name') : null;
        $name = is_string($configured) && trim($configured) !== ''
            ? $configured
            : (string) config('app.name', 'Skeleton Laravel Project');

        return $this->sanitizeSingleLine($name);
    }

    /**
     * Obtiene la descripción resumida del sitio desde la configuración dinámica o un valor por defecto.
     */
    private function resolveSiteDescription(): string
    {
        $configured = function_exists('setting') ? setting('site_description') : null;
        $description = is_string($configured) && trim($configured) !== ''
            ? $configured
            : 'Aplicación web y API REST desarrollada con Laravel, Filament, PostgreSQL y Tailwind CSS. Incluye gestión de contenidos multidioma, blog, páginas dinámicas, SEO automatizado y documentación de API.';

        return $this->sanitizeSingleLine($description);
    }

    /**
     * Construye las líneas Markdown para las páginas dinámicas publicadas usando chunking acotado en memoria.
     *
     * @return list<string>
     */
    private function buildDynamicPagesSection(string $locale): array
    {
        $items = [];

        foreach ([true, false] as $featured) {
            Page::publishedAndActive()
                ->select(['id', 'slug', 'title', 'excerpt', 'seo_description'])
                ->whereNotIn('slug', self::EXCLUDED_DYNAMIC_SLUGS)
                ->where('featured', $featured)
                ->chunkById(200, function ($pages) use (&$items, $locale): void {
                    foreach ($pages as $page) {
                        $title = $this->sanitizeLinkLabel((string) $page->getTranslation('title', $locale));
                        if ($title === '') {
                            continue;
                        }

                        $rawDescription = (string) ($page->getTranslation('excerpt', $locale) ?: $page->getTranslation('seo_description', $locale));
                        $description = $this->sanitizeDescription($rawDescription);
                        $url = route('pages.show', $page->slug);

                        $items[] = $description !== ''
                            ? "- [{$title}]({$url}): {$description}"
                            : "- [{$title}]({$url})";
                    }
                });
        }

        return $items;
    }

    /**
     * Construye las líneas Markdown para los artículos más recientes del blog.
     *
     * @return list<string>
     */
    private function buildRecentPostsSection(string $locale): array
    {
        $posts = Post::publishedAndActive()
            ->select(['id', 'slug', 'title', 'excerpt', 'seo_description'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(self::MAX_RECENT_POSTS)
            ->get();

        $items = [];
        foreach ($posts as $post) {
            $title = $this->sanitizeLinkLabel((string) $post->getTranslation('title', $locale));
            if ($title === '') {
                continue;
            }

            $rawDescription = (string) ($post->getTranslation('excerpt', $locale) ?: $post->getTranslation('seo_description', $locale));
            $description = $this->sanitizeDescription($rawDescription);
            $url = route('blog.show', $post->slug);

            $items[] = $description !== ''
                ? "- [{$title}]({$url}): {$description}"
                : "- [{$title}]({$url})";
        }

        return $items;
    }

    /**
     * Limpia un texto para una sola línea sin etiquetas HTML ni saltos de línea.
     */
    private function sanitizeSingleLine(string $text): string
    {
        $clean = strip_tags($text);
        $clean = (string) preg_replace('/\s+/u', ' ', $clean);

        return trim($clean);
    }

    /**
     * Limpia el texto de un enlace Markdown evitando romper corchetes.
     */
    private function sanitizeLinkLabel(string $text): string
    {
        return str_replace(['[', ']'], ['(', ')'], $this->sanitizeSingleLine($text));
    }

    /**
     * Limpia y recorta una descripción breve para un ítem de llms.txt.
     */
    private function sanitizeDescription(string $text): string
    {
        $clean = $this->sanitizeSingleLine($text);

        return $clean !== '' ? Str::limit($clean, 180) : '';
    }
}
