# Módulo: Traits

*Última actualización: 2026-11-23*

> Traits reutilizables que encapsulan comportamiento compartido entre modelos: generación de slug, estados de contenido, campos SEO, archivos polimórficos, etiquetas, imágenes genéricas, asignación de autor, saneamiento HTML/Markdown, limpieza física de archivos e invalidación de caché.

---

## Resumen

La plataforma utiliza diez traits en `app/Traits/` para evitar duplicación de lógica entre modelos de contenido, multimedia y mantenimiento. Los traits con inicialización se registran automáticamente mediante `boot{TraitName}()` en los modelos que los usan y proporcionan scopes, relaciones, eventos y métodos helper.

---

## HasSlug

**Archivo**: `app/Traits/HasSlug.php`

Genera automáticamente un slug URL-friendly único al crear un registro.

| Característica | Detalle |
|---------------|---------|
| **Eventos** | `saving` (genera slug si está vacío) y `restoring` en modelos con `SoftDeletes` (evita colisiones al restaurar) |
| **Fuente** | Campo `title` por defecto (sobreescribible con `getSlugSource()`) |
| **Traducciones** | Si la fuente es un array (campo traducible), usa el idioma actual → fallback → primer valor |
| **Unicidad** | Verifica contra registros activos en BD y añade sufijo numérico si existe (`-1`, `-2`...) |

**Usado en**: `Post`, `Page`, `Category`, `Section`

---

## HasStatus

**Archivo**: `app/Traits/HasStatus.php`

Gestiona el estado de publicación de contenido con scopes y helpers.

| Scope/Método | Tipo | Descripción |
|--------------|------|-------------|
| `published()` | scope | Solo contenido con `status = published` |
| `draft()` | scope | Solo contenido con `status = draft` |
| `publishedAndActive()` | scope | `status = published` AND `is_active = true` AND (`published_at IS NULL` OR `published_at <= now()`) |
| `isPublished()` | bool | Comprueba si el estado es `published` y no tiene fecha de publicación futura |
| `isDraft()` | bool | Comprueba si el estado es `draft` |

**Usado en**: `Post`, `Page`

---

## HasSeo

**Archivo**: `app/Traits/HasSeo.php`

Proporciona métodos para obtener campos SEO del modelo con fallbacks jerárquicos.

| Método | Fallback | Descripción |
|--------|----------|-------------|
| `getSeoTitleText()` | `seo_title` → `title` → `''` | Título SEO para el idioma actual |
| `getSeoDescriptionText()` | `seo_description` → `excerpt` → `''` | Descripción SEO |
| `getSeoKeywordsText()` | `seo_keywords` → `''` | Keywords SEO |

**Usado en**: `Post`, `Page`

---

## BelongsToUser

**Archivo**: `app/Traits/BelongsToUser.php`

Asigna automáticamente el usuario autenticado como autor al crear contenido.

| Característica | Detalle |
|---------------|---------|
| **Evento** | `creating` — asigna `user_id = auth()->id()` si está vacío y hay usuario logueado |
| **Relación** | `user(): BelongsTo` → acceso al autor con `$model->user` |
| **Scope** | `byUser($userId)` — filtra por usuario propietario |

**Usado en**: `Post`, `Page`

---

## SanitizesHtmlContent

**Archivo**: `app/Traits/SanitizesHtmlContent.php`

Preserva cadenas en Markdown nativo (p. ej. `Post::$content` y `Page::$content`, que se renderizan de forma segura en la capa de vista con `MarkdownService::toSafeHtml()`) y sanea recursivamente estructuras de bloques modulares HTML mediante `HtmlSanitizerService` (bloqueo de `<script>`, `<svg>`, atributos `on*`, esquemas peligrosos y garantía de `rel="noopener noreferrer"` en `target="_blank"`).

**Usado en**: `Post`, `Page`, `Section`

---

## HasFiles

**Archivo**: `app/Traits/HasFiles.php`

Proporciona relación polimórfica `files()` sobre `fileables` (con pivote `role`, `position`, `alt`, `caption`) y helpers para gestionar portada, galería y adjuntos inline:
- `coverFile(): ?File` — Resuelve la portada (`role = 'cover'`).
- `galleryFiles(): Collection` — Devuelve la galería ordenada por `position`.
- `inlineFiles(): Collection` — Devuelve archivos incrustados en Markdown (`role = 'inline'`).
- `syncCoverFile(?int $fileId, ?string $alt = null, ?string $caption = null)`
- `syncGalleryFiles(array $items)` / `syncInlineFiles(array $fileIds)`

**Usado en**: `Post`, `Page`

---

## HasTags

**Archivo**: `app/Traits/HasTags.php`

Proporciona la relación polimórfica `tags()` sobre `taggables` (ordenada por `is_primary DESC, position ASC`) y `syncTagsOrdered(array $tagIds)` para asignar una etiqueta principal (`is_primary = true`) y etiquetas secundarias manteniendo el orden.

**Usado en**: `Post`, `Page`

---

## HasGenericImages

**Archivo**: `app/Traits/HasGenericImages.php`

Expone utilidades y catálogo de rutas hacia las imágenes WebP genéricas de respaldo en `public/images/default/errors/` (`not_found`, `not_authorized`, `not_image`, `error`) cuando un archivo solicitado no existe, no es imagen o carece de permisos.

**Usado en**: `File`, `FileThumbnail`, controladores de servicio de archivos (`/file/*`)

---

## CleansUpStorageFiles

**Archivo**: `app/Traits/CleansUpStorageFiles.php`

Elimina físicamente del disco `public` archivos de imagen y sus miniaturas `-thumb.webp` derivadas cuando se reemplazan o tras un `forceDelete()`, ejecutándose de forma segura tras confirmar la transacción (`DB::afterCommit()`).

**Usado en**: `Post`, `Page`, `Category`, `Slide`, `Section`, `User`

---

## InvalidatesAdminDashboardCache

**Archivo**: `app/Traits/InvalidatesAdminDashboardCache.php`

Invalida de forma determinista las claves cacheadas del dashboard de administración (`admin_stats_overview`, `admin_posts_chart_6m`) y enlaces del footer (`footer_featured_pages`) ante eventos `saved`, `deleted` y `restored` en modelos auditados.

**Usado en**: `User`, `Post`, `Page`, `SentEmail`

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
