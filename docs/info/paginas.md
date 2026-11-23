# Módulo: Páginas

*Última actualización: 2026-11-23*

> Páginas de contenido estático/dinámico traducibles (es/en) en Markdown nativo con tipo editorial, campos SEO, categorías opcionales, etiquetas polimórficas, archivos (`files`) y estados de publicación.

---

## Objetivo y funcionalidad

El módulo de páginas permite crear contenido más permanente y estructural que los posts del blog. Su objetivo es dar soporte a las páginas institucionales y de contenido fijo de la plataforma, como «Sobre nosotros», «Servicios», «Términos y condiciones», «Política de privacidad», etc.

Las páginas comparten la misma arquitectura técnica que los posts (traducciones bilingües, campos SEO, categorías opcionales, estados de publicación, slug automático y asignación de autor), pero se muestran en rutas independientes (`/pages/{slug}`) y están pensadas para contenido que no cambia con frecuencia. Esto permite que el administrador cree y edite páginas completas desde el panel de administración sin necesidad de tocar código ni vistas Blade.

Las páginas legales (`privacy`, `cookies`, `terms`) se consolidan en `PageSeeder` con sus slugs canónicos en inglés y son gestionadas por `StaticPageController` (`/privacy`, `/cookies`, `/terms`) con respaldo automático desde `Section` o textos por defecto. Las páginas dinámicas marcadas como `featured = true` (como `services` o `portfolio`) se muestran automáticamente en el bloque de enlaces destacados del footer. También se exponen endpoints API públicos para consumo externo.

---

## Resumen

Las páginas sirven para contenido más permanente que los posts: «Sobre nosotros», «Servicios», «Términos y condiciones», etc. Comparten la misma arquitectura que los posts (traducciones, SEO, categorías, estados, slug automático, asignación de autor), pero se muestran en rutas independientes (`/pages/{slug}`).

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Modelo | `app/Models/Page.php` |
| Filament Resource | `app/Filament/Admin/Resources/PageResource.php` |
| Controlador Web | `app/Http/Controllers/Web/PageController.php` |
| Controlador API | `app/Http/Controllers/Api/V1/PageApiController.php` |
| Policy | `app/Policies/PagePolicy.php` |
| Migración | `database/migrations/*_create_pages_table.php` |
| Seeder | `database/seeders/PageSeeder.php` |
| Vista - Detalle | `resources/views/pages/show.blade.php` |

---

## Campos del modelo

Idénticos al modelo Post, incluyendo el accessor `$page->image_url` (`imageUrl()` vía `media_url()`). Ver [Posts > Campos del modelo](posts.md#campos-del-modelo).

Campos traducibles: `title`, `content`, `excerpt`, `seo_title`, `seo_description`, `seo_keywords`.

---

## Relaciones

| Relación | Tipo | Modelo | Tabla pivot |
|----------|------|--------|-------------|
| `categories()` | belongsToMany | Category | `category_page` (`is_primary`, `position`) |
| `tags()` | morphToMany | Tag | `taggables` (`is_primary`, `position`) vía `HasTags` |
| `files()` | morphToMany | File | `fileables` (`role`, `position`, `alt`, `caption`) vía `HasFiles` |
| `user()` | belongsTo | User | — (vía trait BelongsToUser) |

---

## Traits utilizados

Mismos que Post: `HasTranslations`, `HasSlug`, `HasStatus`, `HasSeo`, `BelongsToUser`, `SanitizesHtmlContent`, `CleansUpStorageFiles`, `HasFiles`, `HasTags`, `InvalidatesAdminDashboardCache` (invalida también `footer_featured_pages`), `SoftDeletes`, `HasFactory`.

---

## Rutas

### Web

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| GET | `/pages/{slug}` | `pages.show` | Detalle de una página dinámica |
| GET | `/about` | `about` | Sobre nosotros (`StaticPageController@about`) |
| GET | `/privacy` | `privacy` | Política de privacidad (`StaticPageController@privacy`) |
| GET | `/cookies` | `cookies` | Política de cookies (`StaticPageController@cookies`) |
| GET | `/terms` | `terms` | Términos y condiciones (`StaticPageController@terms`) |

### API

| Método | URI | Nombre | Auth | Notas |
|--------|-----|--------|:---:|-------|
| GET | `/api/v1/pages` | `api.v1.pages.index` | ❌ | Eager-loading de `categories`, `tags` y `files.thumbnails`; incluye `cover` (`SocialImageResource`) |
| GET | `/api/v1/pages/{slug}` | `api.v1.pages.show` | ❌ | Detalle con `cover`, `tags`, `categories` e `image_url` |

---

## Panel Admin (Filament)

- **Grupo de navegación**: Contenido
- **Icono**: `heroicon-o-document-text`
- **Labels**: «Página» / «Páginas»
- **Formulario**: Portada polimórfica 16:9 en `files` (`ImageCropField::makeFileRecord16x9('cover_file_id')` sincronizada con el trait `SyncsCoverFileUpload` en `CreatePage`/`EditPage`) + Tabs de traducción (ES/EN con `ContentFormComponents` y `MarkdownEditor`) + slug, campo `type`, estado, destacado, activo, categorías, etiquetas, fecha de publicación y sección SEO colapsable
- **Listado**: `title`, `user.name` (autor), `categories.name`, `status` (badge), `is_active`, `featured` (icono), `published_at` (`slug` toggleable oculto por defecto)
- **Filtros**: Estado (select con `ContentStatus`), Papelera (`TrashedFilter`)

---

## Datos de ejemplo (Seeder)

El `PageSeeder` crea páginas bilingües de ejemplo (sin duplicar `about-us`) e inserta siempre los slugs legales canónicos `privacy`, `cookies` y `terms` con directiva `noindex,follow`. Las vistas dedicadas (`/privacy`, `/cookies`, `/terms`, `/about`) cargan primero el registro `Page` publicado y usan `Section` o el texto localizado de respaldo cuando aún no exista página publicada.

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
