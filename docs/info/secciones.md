# Módulo: Secciones

*Última actualización: 2026-11-23*

> Bloques de contenido dinámico del frontend, agrupados por zona, con título, descripción y contenido Markdown traducibles (es/en). Editables desde el backend sin tocar código.

---

## Objetivo y funcionalidad

El módulo de secciones permite gestionar bloques de contenido reutilizables que se insertan en las distintas páginas del frontend. Su objetivo es que los administradores puedan editar textos, descripciones e imágenes de las páginas públicas (home, about, contact, etc.) directamente desde el panel de administración, sin necesidad de modificar vistas Blade ni desplegar código.

Cada sección tiene un título, una descripción/subtítulo, un contenido en Markdown nativo (editable con `MarkdownEditor` y renderizado de forma segura con `MarkdownService::toSafeHtml()`) y una imagen asociada, todo traducible en español e inglés. Las secciones se agrupan por `zone` (ej: `home`, `about`, `contact`) y se ordenan con el campo `order` dentro de cada zona, lo que permite controlar tanto la distribución como el orden en que aparecen.

Los controladores web cargan las secciones de la zona correspondiente y las pasan a la vista, donde el componente Blade `<x-section-block :section="$section" />` las renderiza automáticamente mostrando el contenido en el idioma actual del visitante. Esto proporciona un sistema CMS ligero donde el frontend es dinámico y editable sin tocar código.

---

## Resumen

Las secciones permiten gestionar bloques de contenido reutilizables que se muestran en las distintas páginas del frontend (home, about, contact, etc.). Cada sección tiene título, descripción, contenido HTML enriquecido e imagen, todo traducible. Se agrupan por `zone` y se ordenan con el campo `order`. El componente Blade `<x-section-block>` las renderiza automáticamente con el idioma del visitante.

---

## Archivos principales

| Tipo | Ruta |
|------|------|
| Modelo | `app/Models/Section.php` |
| Filament Resource | `app/Filament/Admin/Resources/SectionResource.php` |
| Policy | `app/Policies/SectionPolicy.php` |
| Componente Blade | `resources/views/components/section-block.blade.php` |
| Migración | `database/migrations/*_create_sections_table.php` |
| Seeder | `database/seeders/SectionSeeder.php` |

---

## Campos del modelo

| Campo | Tipo | Traducible | Descripción |
|-------|------|:---:|-------------|
| `id` | int (PK) | — | Identificador único |
| `slug` | string (unique) | — | Identificador URL, autogenerado desde el título |
| `zone` | string | — | **Obligatorio**. Zona del frontend: `home`, `about`, `contact`, etc. |
| `title` | json (nullable) | ✅ | Título de la sección (es/en) |
| `description` | json (nullable) | ✅ | Descripción/subtítulo (es/en) |
| `content` | json (nullable) | ✅ | Contenido en Markdown nativo (es/en), editado con `MarkdownEditor` y renderizado seguro con `MarkdownService` |
| `image` | string (nullable) | — | Imagen asociada, almacenada en `storage/app/public/sections` |
| `order` | integer | — | Posición dentro de la zona (menor = primero). Por defecto: 0 |
| `deleted_at` | datetime (nullable) | — | Soft delete |

**Accessor disponible**: `$section->image_url` (`imageUrl()` vía `Attribute`) devuelve la URL pública de la imagen mediante `media_url()` o `null` si no tiene imagen.

---

## Scopes

| Scope | Descripción |
|-------|-------------|
| `forZone($zone)` | Filtra por zona y ordena por `order` ascendente |

---

## Traits

- `HasSlug` — Genera slug único desde el título (`saving` y `restoring`)
- `HasTranslations` — Campos traducibles (spatie/laravel-translatable)
- `SanitizesHtmlContent` — Saneamiento automático de `content` con `HtmlSanitizerService`
- `CleansUpStorageFiles` — Limpieza física de imagen y miniatura tras reemplazo o `forceDelete`
- `SoftDeletes` — Borrado lógico
- `HasFactory` — Factory para tests

Al guardar, eliminar o restaurar una sección se invalidan `sections_{zone}` y `sections_{zone}_ids` (zona actual y original si cambió).

---

## Uso en el frontend

Las secciones se cargan en los controladores (`HomeController` y `StaticPageController`) desde caché escalar (`sections_{zone}`, compatible con `serializable_classes = false`) hidratadas con `Section::hydrate()`, y se renderizan mediante el componente `<x-section-block :section="$section" />` (que delega el cuerpo en `<x-content-blocks>`).

---

## Panel Admin (Filament)

- **Grupo de navegación**: Frontend
- **Icono**: `heroicon-o-squares-2x2`
- **Labels**: «Sección» / «Secciones»
- **Formulario**: Imagen con recorte 16:9 (`ImageCropField::make16x9('image', 'sections')`) + Tabs de traducción (título, descripción y contenido/`MarkdownEditor` en ES/EN) + slug, zona, orden (`minValue(0)`, `maxValue(2147483647)`)
- **Listado**: slug, zona, título, orden. Ordenado por zona por defecto.

---

## Datos de ejemplo (Seeder)

El `SectionSeeder` crea 7 secciones en 3 zonas (home, about, contact). Es idempotente.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-23
