# Módulo: SeoService

*Última actualización: 2026-11-23*

> Servicio para la gestión dinámica de meta tags SEO (title, description, OG, Twitter Cards, JSON-LD) con soporte para carga automática desde modelos.

---

## Objetivo y funcionalidad

El `SeoService` gestiona dinámicamente todos los meta tags SEO de cada página del sitio web. Su objetivo es que cada URL pública tenga meta tags optimizados para buscadores y redes sociales, sin necesidad de hardcodear valores en las vistas Blade.

El servicio acumula los valores SEO (título, descripción, keywords, URL canónica, tipo Open Graph, imagen, directiva robots) y los expone al layout `head.blade.php`, que genera las etiquetas meta estándar, Open Graph, Twitter Cards, JSON-LD structured data, canonical y hreflang. Cada controlador web configura los meta tags de su página mediante una API fluida con encadenamiento de métodos (method chaining), y el servicio se encarga de los fallbacks a los valores por defecto del sistema (cargados desde los settings).

Para modelos con el trait `HasSeo` (posts, páginas), el método `fromModel()` carga automáticamente los campos SEO del modelo (con fallback al título y extracto si los campos SEO están vacíos), simplificando la configuración en los controladores a una sola línea. Esto garantiza que todo el contenido publicado tenga meta tags SEO completos, incluso si el administrador no los rellena explícitamente.

---

## Resumen

El `SeoService` acumula los valores SEO que se inyectan en el layout `head.blade.php`. Cada controlador configura los meta tags de su página mediante una API fluida (method chaining). Los valores por defecto se cargan desde los settings del sistema (`site_title`, `site_description`, `default_meta_keywords`).

---

## Archivo

`app/Services/SeoService.php`

---

## API del servicio

Todos los setters retornan `static` para encadenar:

| Método | Descripción |
|--------|-------------|
| `setTitle(string)` | Título para `<title>` y `og:title` |
| `setDescription(string)` | Meta description y `og:description` |
| `setKeywords(string)` | Meta keywords |
| `setUrl(string)` | URL canónica |
| `setType(string)` | Tipo Open Graph: `website`, `article`, `product`... |
| `setImage(string)` | URL imagen para OG y Twitter Cards |
| `setRobots(string)` | Directiva meta robots (ej: `noindex,follow`) |
| `fromModel(object)` | Carga SEO de un modelo con trait `HasSeo`: llama a `getSeoTitleText()`, `getSeoDescriptionText()`, `getSeoKeywordsText()` y resuelve la imagen priorizando `coverFile()` (`File` polimórfico: miniatura `large` si existe cuando la portada supera `1280px`, o el `File` original si es `<= 1280px`, rellenando URL, ancho, alto y MIME WebP) con respaldo en `$model->image` / `$model->featured_image` |
| `setBreadcrumbs(array)` / `getBreadcrumbs()` | Define y devuelve las migas de pan usadas tanto por `<x-breadcrumbs>` como por Schema.org `BreadcrumbList` |
| `toArray()` | Devuelve título, descripción, `hreflangUrls`, canonical, tipo, imagen (`image`, `imageWidth`, `imageHeight`, `imageType`) y robots |
| `toJsonLd()` | Genera el grafo Schema.org (`Organization`, `WebSite`/`WebPage`, `BlogPosting` con autor `Person` o `Organization`, `BreadcrumbList`) |

---

## Valores por defecto (fallbacks)

Cuando un campo SEO no se establece explícitamente, se usan estos fallbacks:

| Campo | Fallback |
|-------|----------|
| title | `setting('site_title')` → `config('app.name')` |
| description | `setting('site_description')` → `''` |
| keywords | `setting('default_meta_keywords')` → `''` |
| url | `request()->fullUrlWithoutQuery(['lang'])` / `url()->current()` |
| type | `website` |
| image | `asset('images/redes-sociales/og-preview-1200x630.webp')` (`1200×630`) |
| robots | `index,follow` (`noindex,follow` en Auth, legales y errores; `noindex,nofollow` en vistas de error) |

---

## Uso en controladores

```php
public function show(string $slug, SeoService $seo): View
{
    $post = Post::where('slug', $slug)->firstOrFail();
    $seo->fromModel($post)->setType('article');
    return view('posts.show', compact('post', 'seo'));
}
```

---

## Integración con el layout

La vista `resources/views/layouts/head.blade.php` recibe `$seo->toArray()` y genera:
- Meta tags básicos (charset, viewport, csrf, title, description, keywords, robots)
- Canonical URL y `hreflang` generados mediante `parse_url` + `http_build_query` (compatible con paginación y filtros, p. ej. `?page=2&lang=es`) y `x-default`
- Open Graph (`og:locale` desde `config/locales.php`, `og:image:type`, `og:image:width`/`og:image:height`) y Twitter Cards (`@handle` validado)
- JSON-LD structured data (`WebSite` / `BlogPosting` / `Organization` / `BreadcrumbList`)
- Archivo `/robots.txt` dinámico servido por `App\Http\Controllers\Web\RobotsController` con `Sitemap:` basado en `APP_URL`

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
