# Módulo: Etiquetas (`tags`)

*Última actualización: 2026-11-23*

> Taxonomía transversal polimórfica compartida entre posts, páginas y modelos derivados, con nombres traducibles (`es`/`en`), marca de etiqueta principal (`is_primary`) y orden relativo (`position`).

---

## 1. Resumen del Módulo

El módulo de etiquetas (`Tag`) complementa a las categorías permitiendo clasificar cualquier contenido mediante palabras clave estructuradas y traducibles. Se vincula polimórficamente mediante la tabla pivot `taggables`, lo que permite que tanto `Post`, `Page` como futuros módulos de proyectos derivados (`Project`, `News`, etc.) compartan un único catálogo de etiquetas sin crear múltiples tablas pivot.

---

## 2. Archivos Principales Involucrados

| Capa / Tipo | Ruta del Archivo | Responsabilidad Principal |
|-------------|------------------|---------------------------|
| **Modelo** | `app/Models/Tag.php` | Modelo traducible con `HasSlug`, `SoftDeletes` e invalidación de caché `tags_cache_version` |
| **Trait** | `app/Traits/HasTags.php` | Relación `tags()` ordenada por `is_primary DESC`, `position ASC` |
| **Migración** | `database/migrations/2026_11_23_000020_enrich_content_taxonomy_and_tags.php` | Tablas `tags` y `taggables` e índice único parcial `WHERE deleted_at IS NULL` |
| **Factory** | `database/factories/TagFactory.php` | Factoría con estados `active()` e `inactive()` |
| **Seeder** | `database/seeders/TagSeeder.php` | Semilla idempotente registrada en `DatabaseSeeder` y `DummyDataSeeder` |
| **Filament Resource** | `app/Filament/Admin/Resources/TagResource.php` | CRUD completo en `/admin/tags` + `ContentFormComponents::tagsSelect()` |
| **Policy** | `app/Policies/TagPolicy.php` | Autorización exclusiva para administradores activos (`isActiveAdmin()`) |
| **API v1** | `app/Http/Controllers/Api/V1/TagApiController.php`, `app/Http/Resources/TagResource.php` | Endpoints públicos cacheados `GET /api/v1/tags` y `GET /api/v1/tags/{slug}` |
| **Tests** | `tests/Feature/Api/TagApiTest.php`, `tests/Feature/Admin/ResourcesCrudTest.php` | Cobertura API pública y Filament CRUD sobre PostgreSQL 18 |

---

## 3. Esquema de Base de Datos

**Tablas**: `tags`, `taggables` (PostgreSQL 18+)

| Tabla | Campos | Descripción |
|-------|--------|-------------|
| `tags` | `id`, `slug`, `name` (`jsonb`), `description` (`jsonb`, nullable), `is_active` (`boolean`), `timestamps`, `deleted_at` | Índice único parcial `tags_slug_unique ON tags (slug) WHERE deleted_at IS NULL` |
| `taggables` | `id`, `tag_id`, `taggable_type`, `taggable_id`, `is_primary` (`boolean`), `position` (`smallint`) | Único `(tag_id, taggable_type, taggable_id)` e índice polimórfico |

---

## 4. Relaciones, Traits, Scopes y Métodos Relevantes

- `Tag::posts()` / `Tag::pages()`: Relaciones `morphedByMany` con `withPivot(['is_primary', 'position'])`.
- `Tag::scopeActive(Builder $query)`: Filtra etiquetas con `is_active = true`.
- `HasTags::tags()`: Relación `morphToMany` lista para reutilizar en cualquier modelo Eloquent.

---

## 5. Rutas Web y API

### Rutas API REST (`routes/api.php`)
| Método | URI | Nombre de Ruta | Middleware | Descripción |
|--------|-----|----------------|------------|-------------|
| `GET` | `/api/v1/tags` | `api.v1.tags.index` | `api`, `throttle:60,1` | Listado paginado y cacheado de etiquetas activas |
| `GET` | `/api/v1/tags/{slug}` | `api.v1.tags.show` | `api`, `throttle:60,1` | Detalle de etiqueta activa por slug (`404` si inactiva/inexistente) |

---

## 6. Configuración en Filament (`/admin`)

- **Resource**: `App\Filament\Admin\Resources\TagResource`
- **Grupo de Navegación**: `__('filament.nav_content')` (`navigationSort = 5`)
- **Icono**: `heroicon-o-hashtag`
- **Selector integrado**: `ContentFormComponents::tagsSelect()` disponible en `PostResource` y `PageResource` con creación rápida segura.

---

## 7. Contenido Gestionable

| Campo | Traducible | Descripción |
|-------|:----------:|-------------|
| `name` | Sí (`es`, `en`) | Nombre visible de la etiqueta |
| `description` | Sí (`es`, `en`) | Descripción breve opcional |
| `slug` | No | Identificador URL único |
| `is_active` | No | Visibilidad pública y en listados API |

---

> Creado: 2026-11-23 · Última revisión: 2026-11-23
