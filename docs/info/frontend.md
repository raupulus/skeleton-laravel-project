# Módulo: Frontend público

*Última actualización: 2026-11-21*

> Layout principal, barra de navegación, pie de página, componentes Blade reutilizables y páginas públicas del sitio web con Tailwind CSS v4, `@fontsource/figtree` autoalojada y Alpine.js.

---

## Resumen

El frontend público incluye el layout HTML5 con Tailwind CSS v4 y tipografía Figtree autoalojada, la barra de navegación responsive (`lg:`) con Alpine.js, el pie de página con enlaces legales y páginas destacadas, componentes Blade reutilizables (carrusel, tarjeta de post, selector de idioma, mensajes flash, secciones dinámicas, bloques modulares, breadcrumbs, páginas de error, script de reCAPTCHA v3, botones, inputs y modales `<dialog>`) y las páginas: home, blog con filtros, detalle de post, detalle de página, about, contacto, privacidad, cookies, términos y `robots.txt` dinámico.

---

## Archivos de layout

| Archivo | Descripción |
|---------|-------------|
| `resources/views/layouts/app.blade.php` | Layout principal HTML5 (`min-h-dvh`) con `@vite`, `@stack`, navbar y footer |
| `resources/views/layouts/guest.blade.php` | Layout centrado para páginas de autenticación (`noindex,follow`, títulos únicos y flash messages) |
| `resources/views/layouts/head.blade.php` | Meta tags SEO completos (OG, Twitter, JSON-LD, canonical, `hreflang`, favicon SVG) |
| `resources/views/layouts/navbar.blade.php` | Cabecera `<header>` responsive (`lg:`) con Alpine.js, enlace a `/admin` para administradores y switcher de idioma |
| `resources/views/layouts/footer.blade.php` | Pie de página (`bg-gray-800`) con enlaces legales (`/privacy`, `/cookies`, `/terms`), bloque condicional de páginas destacadas (`footer_featured_pages`), redes sociales y copyright |

---

## Componentes Blade

> Para el catálogo completo de componentes de UI (botones, inputs, labels, modales, dropdowns), consulte [COMPONENTS.md](COMPONENTS.md).

| Componente | Archivo | Descripción |
|------------|---------|-------------|
| `<x-flash-messages />` | `components/flash-messages.blade.php` | Mensajes flash (`success`, `error`, `warning`, `info`) con `role="status" aria-live="polite"` y auto-ocultado vía Alpine.js |
| `<x-language-switcher />` | `components/language-switcher.blade.php` | Selector de idioma ES/EN (`min-h-[44px]`) |
| `<x-post-card :post="$post" />` | `components/post-card.blade.php` | Tarjeta de post: imagen, título, extracto, categorías, fecha y enlace |
| `<x-slide-carousel zone="home" :slides="$slides" />` | `components/slide-carousel.blade.php` | Carrusel accesible por zona con Alpine.js, swipe táctil y `prefers-reduced-motion` |
| `<x-section-block :section="$section" />` | `components/section-block.blade.php` | Bloque de sección dinámica: título, descripción, contenido (`<x-content-blocks>`) e imagen |
| `<x-content-blocks :content="$content" />` | `components/content-blocks.blade.php` | Renderizador unificado de HTML rico o bloques modulares (`text`, `image`, `video` `youtube-nocookie.com`, `cta`, `quote`) |
| `<x-breadcrumbs :items="$breadcrumbs" />` | `components/breadcrumbs.blade.php` | Migas de pan accesibles sincronizadas con `SeoService::getBreadcrumbs()` |
| `<x-static-page-layout />` | `components/static-page-layout.blade.php` | Plantilla común para páginas institucionales y legales con respaldo `Page` → `Section` → texto por defecto |
| `<x-error-page />` | `components/error-page.blade.php` | Plantilla unificada para páginas de error HTTP (`noindex,nofollow`) |
| `<x-pagination :paginator="$posts" />` | `components/pagination.blade.php` | Paginación traducida al español (`resources/views/vendor/pagination/tailwind.blade.php`, objetivos táctiles `≥ 44×44px`) |
| `<x-recaptcha-script action="..." />` | `components/recaptcha-script.blade.php` | Inyección invisible de Google reCAPTCHA v3 al enviar formularios públicos |

---

## Páginas

| Página | Vista | Ruta | Controlador |
|--------|-------|------|-------------|
| Home | `home.blade.php` | `/` | `HomeController@index` |
| Blog (listado) | `posts/index.blade.php` | `/blog` | `PostController@index` |
| Blog (detalle) | `posts/show.blade.php` | `/blog/{slug}` | `PostController@show` |
| Página dinámica | `pages/show.blade.php` | `/pages/{slug}` | `PageController@show` |
| Sobre nosotros | `about.blade.php` | `/about` | `StaticPageController@about` |
| Contacto | `contact.blade.php` | `/contact` | `ContactController@show/send` |
| Privacidad | `privacy.blade.php` | `/privacy` | `StaticPageController@privacy` |
| Cookies | `cookies.blade.php` | `/cookies` | `StaticPageController@cookies` |
| Términos | `terms.blade.php` | `/terms` | `StaticPageController@terms` |
| Robots | *(texto plano)* | `/robots.txt` | `RobotsController@index` |

### Errores personalizados (`resources/views/errors/`)

| Vista | Descripción |
|-------|-------------|
| `errors/403.blade.php` | Acceso prohibido |
| `errors/404.blade.php` | Página no encontrada |
| `errors/419.blade.php` | Sesión expirada (CSRF) |
| `errors/429.blade.php` | Demasiadas peticiones (rate limit) |
| `errors/500.blade.php` | Error interno del servidor |
| `errors/503.blade.php` | Servicio en mantenimiento / no disponible |

---

## Controladores Web

| Controlador | Ruta |
|-------------|------|
| `HomeController` | `app/Http/Controllers/Web/HomeController.php` |
| `PostController` | `app/Http/Controllers/Web/PostController.php` |
| `PageController` | `app/Http/Controllers/Web/PageController.php` |
| `ContactController` | `app/Http/Controllers/Web/ContactController.php` |
| `StaticPageController` | `app/Http/Controllers/Web/StaticPageController.php` |
| `RobotsController` | `app/Http/Controllers/Web/RobotsController.php` |
| `LanguageController` | `app/Http/Controllers/Web/LanguageController.php` |
| `LogDownloadController` | `app/Http/Controllers/Web/LogDownloadController.php` |

---

## Stack frontend

| Tecnología | Uso |
|------------|-----|
| **Tailwind CSS 4** | Estilos utility-first con `@import "tailwindcss" source(none)` y `@theme` en `resources/css/app.css` |
| **@fontsource/figtree** | Fuente Figtree (400, 500, 600, 700) autoalojada localmente sin peticiones a CDN externos |
| **Alpine.js 3** | Interactividad ligera (menú hamburguesa, carrusel, flash messages, anti-doble envío y modales `<dialog>`) |
| **Vue 3** | Preparado (componentes en `resources/js/components/`), no usado en producción todavía |
| **Vite 8 + pnpm 11** | Bundler de assets (CSS + JS) gestionado con `pnpm` |

---

> Creado: 2026-11-01 · Última revisión: 2026-11-21
