<?php

namespace App\Services;

use App\Models\File;

/**
 * Servicio para la gestión dinámica de meta tags SEO y Schema.org JSON-LD.
 * Acumula los valores SEO que se inyectan en el layout head.blade.php.
 *
 * Uso: $seo->setTitle('Mi título')->setDescription('Mi descripción')
 */
class SeoService
{
    /** @var string Título de la página */
    private string $title = '';

    /** @var string Descripción de la página */
    private string $description = '';

    /** @var string Palabras clave para meta keywords */
    private string $keywords = '';

    /** @var string URL base de la página (sin parámetros de idioma) */
    private string $url = '';

    /** @var string Tipo de contenido para Open Graph (website, article, etc.) */
    private string $type = 'website';

    /** @var string URL de la imagen para Open Graph y Twitter Cards */
    private string $image = '';

    /** @var int|null Ancho de la imagen Open Graph en píxeles */
    private ?int $imageWidth = null;

    /** @var int|null Alto de la imagen Open Graph en píxeles */
    private ?int $imageHeight = null;

    /** @var string|null Tipo MIME de la imagen Open Graph */
    private ?string $imageType = null;

    /** @var string Directiva para meta robots (index,follow / noindex,follow...) */
    private string $robots = 'index,follow';

    /** @var string|null Nombre del autor del contenido */
    private ?string $author = null;

    /** @var string|null Fecha de publicación en formato ISO 8601 */
    private ?string $publishedAt = null;

    /** @var string|null Fecha de última modificación en formato ISO 8601 */
    private ?string $modifiedAt = null;

    /** @var array<int, array{name: string, url: string}> Migas de pan para BreadcrumbList JSON-LD */
    private array $breadcrumbs = [];

    /**
     * Establece el título de la página.
     */
    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Establece la descripción meta de la página.
     */
    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Establece las palabras clave meta de la página.
     */
    public function setKeywords(string $keywords): static
    {
        $this->keywords = $keywords;

        return $this;
    }

    /**
     * Establece la URL base de la página.
     */
    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Establece el tipo de contenido Open Graph (website, article, product...).
     */
    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Establece la imagen para Open Graph y Twitter Cards.
     */
    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Establece la directiva meta robots para la página.
     */
    public function setRobots(string $robots): static
    {
        $this->robots = $robots;

        return $this;
    }

    /**
     * Establece el nombre del autor del contenido.
     */
    public function setAuthor(?string $author): static
    {
        $this->author = $author;

        return $this;
    }

    /**
     * Establece la fecha de publicación en formato ISO 8601.
     */
    public function setPublishedAt(?string $publishedAt): static
    {
        $this->publishedAt = $publishedAt;

        return $this;
    }

    /**
     * Establece la fecha de última modificación en formato ISO 8601.
     */
    public function setModifiedAt(?string $modifiedAt): static
    {
        $this->modifiedAt = $modifiedAt;

        return $this;
    }

    /**
     * Define las migas de pan para generar BreadcrumbList en JSON-LD.
     *
     * @param  array<int, array{name: string, url: string}>  $breadcrumbs
     */
    public function setBreadcrumbs(array $breadcrumbs): static
    {
        $this->breadcrumbs = $breadcrumbs;

        return $this;
    }

    /**
     * Devuelve las migas de pan configuradas para renderizado en la vista y JSON-LD.
     *
     * @return array<int, array{name: string, url: string}>
     */
    public function getBreadcrumbs(): array
    {
        return $this->breadcrumbs;
    }

    /**
     * Carga automáticamente los datos SEO desde un modelo que use el trait HasSeo.
     */
    public function fromModel(object $model): static
    {
        if (method_exists($model, 'getSeoTitleText')) {
            $this->title = $model->getSeoTitleText() ?: $this->title;
        }
        if (method_exists($model, 'getSeoDescriptionText')) {
            $this->description = $model->getSeoDescriptionText() ?: $this->description;
        }
        if (method_exists($model, 'getSeoKeywordsText')) {
            $this->keywords = $model->getSeoKeywordsText() ?: $this->keywords;
        }
        $cover = null;
        if (method_exists($model, 'coverFile') && (! method_exists($model, 'relationLoaded') || $model->relationLoaded('files'))) {
            $cover = $model->coverFile();
        }

        if ($cover instanceof File && $cover->isImage()) {
            $largeThumb = $cover->relationLoaded('thumbnails')
                ? $cover->thumbnails->firstWhere('key', 'large')
                : $cover->thumbnails()->where('key', 'large')->first();
            $ogThumb = $largeThumb ?? $cover;

            $this->image = $ogThumb->url;
            $this->imageWidth = ($ogThumb->width ?: $cover->width) ?: null;
            $this->imageHeight = ($ogThumb->height ?: $cover->height) ?: null;
            $this->imageType = $ogThumb->mime_type ?: $cover->mime_type;
        } elseif (! empty($model->image)) {
            $this->image = media_url($model->image);
        } elseif (! empty($model->featured_image)) {
            $this->image = $model->featured_image;
        }

        $author = null;
        if (method_exists($model, 'relationLoaded')) {
            if ($model->relationLoaded('user') && isset($model->user)) {
                $author = $model->user->name ?? null;
            }
        } elseif (isset($model->user)) {
            $author = $model->user->name ?? null;
        }

        if (is_string($author) && $author !== '') {
            $this->author = $author;
        }

        if (! empty($model->published_at) && method_exists($model->published_at, 'toIso8601String')) {
            $this->publishedAt = $model->published_at->toIso8601String();
        }

        if (! empty($model->updated_at) && method_exists($model->updated_at, 'toIso8601String')) {
            $this->modifiedAt = $model->updated_at->toIso8601String();
        }

        return $this;
    }

    /**
     * Convierte los datos SEO a un array para pasar a la vista.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $siteTitle = (string) setting('site_title', config('app.name'));
        $rawBaseUrl = $this->url ?: (request()->fullUrlWithoutQuery(['lang']) ?: url()->current());
        $baseUrl = $this->withoutQueryKey($rawBaseUrl, 'lang');
        $availableLocales = (array) config('locales.available', ['es', 'en']);
        $langParam = request()->query('lang');
        $canonicalUrl = (is_string($langParam) && in_array($langParam, $availableLocales, true))
            ? $this->withQueryParam($baseUrl, 'lang', $langParam)
            : $baseUrl;

        $hreflangUrls = [];
        foreach ($availableLocales as $locale) {
            $loc = (string) $locale;
            $hreflangUrls[$loc] = $this->withQueryParam($baseUrl, 'lang', $loc);
        }

        $isDefaultImage = empty($this->image);
        $imageUrl = $isDefaultImage
            ? asset('images/redes-sociales/og-preview-1200x630.webp')
            : $this->image;

        return [
            'title' => $this->title ?: $siteTitle,
            'description' => $this->description ?: (string) setting('site_description', ''),
            'keywords' => $this->keywords ?: (string) setting('default_meta_keywords', ''),
            'baseUrl' => $baseUrl,
            'hreflangUrls' => $hreflangUrls,
            'url' => $canonicalUrl,
            'type' => $this->type,
            'image' => $imageUrl,
            'imageWidth' => $this->imageWidth ?? ($isDefaultImage ? 1200 : null),
            'imageHeight' => $this->imageHeight ?? ($isDefaultImage ? 630 : null),
            'imageType' => $this->imageType ?? ($isDefaultImage ? 'image/webp' : null),
            'robots' => $this->robots,
            'author' => $this->author ?: $siteTitle,
            'publishedAt' => $this->publishedAt,
            'modifiedAt' => $this->modifiedAt,
            'breadcrumbs' => $this->breadcrumbs,
        ];
    }

    /**
     * Elimina un parámetro concreto de una URL preservando esquema, host, ruta y demás query params.
     */
    private function withoutQueryKey(string $url, string $key): string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['query'])) {
            return $url;
        }

        parse_str($parts['query'], $params);
        unset($params[$key]);

        return $this->rebuildUrl($parts, $params);
    }

    /**
     * Añade o sustituye un parámetro de consulta en una URL preservando query params existentes.
     */
    private function withQueryParam(string $url, string $key, string $value): string
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            $separator = str_contains($url, '?') ? '&' : '?';

            return $url.$separator.urlencode($key).'='.urlencode($value);
        }

        $params = [];
        if (! empty($parts['query'])) {
            parse_str($parts['query'], $params);
        }
        $params[$key] = $value;

        return $this->rebuildUrl($parts, $params);
    }

    /**
     * Reconstruye una URL completa desde sus segmentos parse_url y array de query params.
     *
     * @param  array<string, mixed>  $parts
     * @param  array<array-key, mixed>  $params
     */
    private function rebuildUrl(array $parts, array $params): string
    {
        $scheme = isset($parts['scheme']) ? $parts['scheme'].'://' : '';
        $host = (string) ($parts['host'] ?? '');
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';
        $path = (string) ($parts['path'] ?? '');
        $queryString = http_build_query($params);
        $query = $queryString !== '' ? '?'.$queryString : '';
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

        return $scheme.$host.$port.$path.$query.$fragment;
    }

    /**
     * Construye el grafo Schema.org JSON-LD completo para la página actual.
     *
     * @return array<string, mixed>
     */
    public function toJsonLd(): array
    {
        $data = $this->toArray();
        $siteTitle = (string) setting('site_title', config('app.name'));
        $siteUrl = url('/');
        $logoUrl = asset('images/logos/logo-180x180.png');

        $sameAs = array_values(array_filter([
            setting('facebook_url'),
            setting('twitter_url'),
            setting('instagram_url'),
            setting('linkedin_url'),
            setting('github_url'),
        ]));

        $organization = array_filter([
            '@type' => 'Organization',
            '@id' => $siteUrl.'/#organization',
            'name' => $siteTitle,
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
            ],
            'email' => setting('contact_email') ?: null,
            'telephone' => setting('contact_phone') ?: null,
            'sameAs' => ! empty($sameAs) ? $sameAs : null,
        ]);

        $graph = [$organization];

        if ($data['type'] === 'article') {
            $graph[] = array_filter([
                '@type' => 'BlogPosting',
                '@id' => $data['url'].'#article',
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $data['url'],
                ],
                'headline' => $data['title'],
                'name' => $data['title'],
                'description' => $data['description'],
                'image' => [$data['image']],
                'url' => $data['url'],
                'inLanguage' => app()->getLocale(),
                'datePublished' => $data['publishedAt'],
                'dateModified' => $data['modifiedAt'] ?? $data['publishedAt'],
                'author' => $this->author !== null
                    ? ['@type' => 'Person', 'name' => $data['author']]
                    : [
                        '@type' => 'Organization',
                        '@id' => $siteUrl.'/#organization',
                        'name' => $siteTitle,
                    ],
                'publisher' => [
                    '@id' => $siteUrl.'/#organization',
                ],
            ]);
        } else {
            $graph[] = array_filter([
                '@type' => 'WebSite',
                '@id' => $siteUrl.'/#website',
                'name' => $siteTitle,
                'description' => (string) setting('site_description', ''),
                'url' => $siteUrl,
                'inLanguage' => app()->getLocale(),
                'publisher' => [
                    '@id' => $siteUrl.'/#organization',
                ],
            ]);

            $graph[] = array_filter([
                '@type' => 'WebPage',
                '@id' => $data['url'].'#webpage',
                'name' => $data['title'],
                'description' => $data['description'],
                'url' => $data['url'],
                'inLanguage' => app()->getLocale(),
                'isPartOf' => [
                    '@id' => $siteUrl.'/#website',
                ],
                'datePublished' => $data['publishedAt'],
                'dateModified' => $data['modifiedAt'],
            ]);
        }

        if (! empty($this->breadcrumbs)) {
            $items = [];
            foreach ($this->breadcrumbs as $index => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ];
            }

            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $data['url'].'#breadcrumb',
                'itemListElement' => $items,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }
}
