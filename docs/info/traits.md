# Módulo: Traits

*Última actualización: 2026-11-21*

> Traits reutilizables que encapsulan comportamiento compartido entre modelos: generación de slug, estados de contenido, campos SEO, asignación de autor, saneamiento HTML, limpieza física de archivos e invalidación de caché.

---

## Resumen

La plataforma utiliza siete traits para evitar duplicación de lógica entre los modelos de contenido y mantenimiento. Los traits se registran automáticamente mediante `boot{TraitName}()` en los modelos que los usan y proporcionan scopes, relaciones, eventos y métodos helper.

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

Sanea automáticamente campos HTML y bloques modulares antes de persistirse mediante `HtmlSanitizerService` (bloqueo de `<script>`, `<svg>`, atributos `on*`, esquemas peligrosos y garantía de `rel="noopener noreferrer"` en `target="_blank"`).

**Usado en**: `Post`, `Page`, `Section`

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

> Creado: 2026-08-26 · Última revisión: 2026-11-21
