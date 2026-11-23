# Módulo: Posts (Blog)

*Última actualización: 2026-11-23*

> Sistema de blog con artículos traducibles (es/en) en Markdown nativo, tipo editorial, categorías jerárquicas, etiquetas polimórficas, archivos (`files`), campos SEO y estados de publicación.

---

## Objetivo y funcionalidad

El módulo de posts implementa el sistema de blog de la plataforma, permitiendo publicar artículos con contenido enriquecido. Su objetivo es ofrecer un sistema de publicación completo, bilingüe y optimizado para SEO, gestionable desde el panel de administración y visible públicamente en el frontend.

Cada post soporta traducciones en español e inglés para todos sus campos de contenido (título, cuerpo, extracto) y campos SEO (título SEO, meta descripción, keywords), lo que permite mantener versiones del artículo en ambos idiomas de forma independiente. Los posts se pueden organizar mediante categorías (relación muchos a muchos), marcar como destacados, y gestionar con un flujo de publicación basado en estados (borrador → publicado).

En el frontend, el blog se presenta con un listado paginado de posts publicados en `/blog` y una vista de detalle en `/blog/{slug}`. El SEO se gestiona automáticamente mediante el trait `HasSeo` y el `SeoService`, que inyectan los meta tags apropiados en cada página. También se exponen endpoints API públicos para que aplicaciones externas consuman los posts.

El autor se asigna automáticamente al usuario logueado mediante el trait `BelongsToUser`, sin que aparezca en el formulario del panel admin. El slug se genera automáticamente desde el título si no se especifica manualmente.

---

## Resumen

Los posts conforman el sistema de blog de la plataforma. Cada post soporta traducciones en español e inglés para título, contenido, extracto y campos SEO. Pueden asignarse a múltiples categorías, marcarse como destacados y gestionarse con estados de borrador/publicado. El autor se asigna automáticamente al crear (usuario logueado) y no aparece en el formulario.

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Modelo | `app/Models/Post.php` |
| Filament Resource | `app/Filament/Admin/Resources/PostResource.php` |
| Controlador Web | `app/Http/Controllers/Web/PostController.php` |
| Controlador API | `app/Http/Controllers/Api/V1/PostApiController.php` |
| Policy | `app/Policies/PostPolicy.php` |
| Migración | `database/migrations/*_create_posts_table.php` |
| Seeder | `database/seeders/PostSeeder.php` |
| Vista - Listado | `resources/views/posts/index.blade.php` |
| Vista - Detalle | `resources/views/posts/show.blade.php` |

---

## Campos del modelo

| Campo | Tipo | Traducible | Descripción |
|-------|------|:---:|-------------|
| `id` | int (PK) | — | Identificador único |
| `slug` | string (unique) | — | URL amigable, autogenerado desde el título si está vacío |
| `type` | string(64) (nullable) | — | Tipo editorial opcional (`guide-novice`, `tech-news`, etc.) |
| `title` | json | ✅ | Título del post (es/en) |
| `content` | json | ✅ | Contenido en Markdown nativo (es/en), renderizado con `MarkdownService::toSafeHtml()` |
| `excerpt` | json | ✅ | Extracto/resumen breve (es/en) |
| `seo_title` | json | ✅ | Título optimizado para buscadores (es/en) |
| `seo_description` | json | ✅ | Meta descripción para buscadores (es/en) |
| `seo_keywords` | json | ✅ | Palabras clave para SEO (es/en) |
| `image` | string (nullable) | — | Imagen destacada, almacenada en `storage/app/public/posts` |
| `youtube_url` | string(255) (nullable) | — | URL opcional de vídeo de YouTube (accessor `$post->youtube_embed_url` hacia `youtube-nocookie.com`) |
| `status` | enum (ContentStatus) | — | Estado: `draft` o `published` |
| `is_active` | boolean | — | Control adicional de visibilidad |
| `featured` | boolean | — | Si el post está marcado como destacado |
| `user_id` | int (FK) | — | Autor, asignado automáticamente vía trait `BelongsToUser` |
| `published_at` | datetime (nullable) | — | Fecha de publicación |
| `deleted_at` | datetime (nullable) | — | Soft delete |

**Accessor disponible**: `$post->image_url` (`imageUrl()` vía `Attribute`) devuelve la URL pública de la imagen mediante `media_url()` o `null` si no tiene imagen.

---

## Relaciones

| Relación | Tipo | Modelo | Tabla pivot |
|----------|------|--------|-------------|
| `categories()` | belongsToMany | Category | `category_post` (`is_primary`, `position`) |
| `tags()` | morphToMany | Tag | `taggables` (`is_primary`, `position`) vía `HasTags` |
| `files()` | morphToMany | File | `fileables` (`role`, `position`, `alt`, `caption`) vía `HasFiles` |
| `user()` | belongsTo | User | — (vía trait BelongsToUser) |

---

## Traits utilizados

| Trait | Funcionalidad |
|-------|--------------|
| `HasTranslations` | Campos traducibles (spatie/laravel-translatable) |
| `HasSlug` | Generación automática de slug único desde el título (`saving` y `restoring`) |
| `HasStatus` | Scopes `published()`, `draft()`, `publishedAndActive()` (respetando `published_at <= now()`) y helpers `isPublished()`, `isDraft()` |
| `HasSeo` | Métodos `getSeoTitleText()`, `getSeoDescriptionText()`, `getSeoKeywordsText()` con fallbacks |
| `BelongsToUser` | Asignación automática de `user_id` al crear y relación `user()` |
| `SanitizesHtmlContent` | Preserva Markdown limpio en cadenas y sanea HTML recursivamente en bloques modulares |
| `HasFiles` | Vinculación polimórfica de portada, galería e imágenes inline con `File` |
| `HasTags` | Vinculación polimórfica de etiquetas ordenadas (`taggables`) |
| `CleansUpStorageFiles` | Borrado seguro de imagen y miniatura tras reemplazo o `forceDelete` |
| `InvalidatesAdminDashboardCache` | Invalidación de métricas y gráfico de posts del dashboard |
| `SoftDeletes` | Borrado lógico |

---

## Rutas

### Web

| Método | URI | Nombre | Descripción |
|--------|-----|--------|-------------|
| GET | `/blog` | `blog.index` | Listado paginado de posts publicados con filtro `?category={slug}`, búsqueda insensible a mayúsculas `?q=` y `404` si `?page > 1` queda vacío |
| GET | `/blog/{slug}` | `blog.show` | Detalle de un post publicado y activo |

### API

| Método | URI | Nombre | Auth | Notas |
|--------|-----|--------|:---:|-------|
| GET | `/api/v1/posts` | `api.v1.posts.index` | ❌ | Eager-loading de `categories`, `tags` y `files.thumbnails`; incluye `cover` (`SocialImageResource`) |
| GET | `/api/v1/posts/{slug}` | `api.v1.posts.show` | ❌ | Detalle con `cover`, `tags`, `categories` e `image_url` |

---

## Panel Admin (Filament)

- **Grupo de navegación**: Contenido
- **Icono**: `heroicon-o-newspaper`
- **Formulario**: Portada polimórfica 16:9 en `files` (`ImageCropField::makeFileRecord16x9('cover_file_id')` sincronizada con el trait `SyncsCoverFileUpload` en `CreatePost`/`EditPost`) + Tabs de traducción (ES/EN) con `ContentFormComponents` (`MarkdownEditor`, selector de categorías y etiquetas con creación rápida segura, campo `type`, slug y sección SEO colapsable) + estado, destacado, activo y fecha de publicación
- **Listado**: Columnas `title`, `user.name` (autor), `categories.name`, `status` (badge), `is_active`, `featured` (icono), `published_at` (`slug` toggleable oculto por defecto)
- **Acciones**: Editar, Eliminar, Restaurar, Eliminar permanentemente

---

## Datos de ejemplo (Seeder)

El `PostSeeder` crea 10 posts con traducciones es/en (8 publicados, 2 borradores). Es idempotente.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-23
