# Plantilla Oficial de Documentación de Módulos

*Última actualización: 2026-11-21*

> Esta plantilla es el estándar oficial obligatorio para documentar cualquier módulo nuevo o existente en `docs/info/[nombre-modulo].md`.
> Mantén la estructura de 7 puntos, usando descripciones concisas y tablas limpias para optimizar la comprensión humana y el consumo de tokens por agentes de IA.

---

## 1. Resumen del Módulo

[Descripción concisa de 1 a 3 frases explicando la responsabilidad de negocio del módulo, su propósito en la plataforma y si interactúa con el frontend público, intranet administrativa o API REST].

*Ejemplo: El módulo de Noticias (`NewsItem`) gestiona los comunicados de prensa y artículos de actualidad de la empresa. Permite la publicación multilingüe programada desde el panel administrativo Filament y expone endpoints de consulta tanto en la web pública como en la API REST v1.*

---

## 2. Archivos Principales Involucrados

| Capa / Tipo | Ruta del Archivo | Responsabilidad Principal |
|-------------|------------------|---------------------------|
| **Modelo** | `app/Models/[Model].php` | Definición de tabla, `$translatable`, `casts()`, traits, scopes y relaciones Eloquent |
| **Migración** | `database/migrations/YYYY_MM_DD_HHMMSS_create_[table]_table.php` | Esquema PostgreSQL 18 e índices con comentarios 100% en español |
| **Factory** | `database/factories/[Model]Factory.php` | Factoría para tests con estados (`published`, `draft`, `featured`, `inactive`) |
| **Seeder** | `database/seeders/[Model]Seeder.php` | Datos corporativos idempotentes (`firstOrCreate`) registrados en `DatabaseSeeder` y `DummyDataSeeder` |
| **Filament Resource** | `app/Filament/Admin/Resources/[Model]Resource.php` | Definición del recurso, navegación, iconos, formulario (`ImageCropField`/`ContentFormComponents`) y tabla |
| **Filament Pages** | `app/Filament/Admin/Resources/[Model]Resource/Pages/` | Clases `List[Models]`, `Create[Model]`, `Edit[Model]` |
| **Policy** | `app/Policies/[Model]Policy.php` | Reglas de autorización registradas en `AppServiceProvider` (`isActiveAdmin()`) |
| **Controlador Web** | `app/Http/Controllers/Web/[Model]Controller.php` | Renderizado de vistas públicas (`index`, `show`), caché escalar y SEO (`SeoService`) |
| **Controlador API** | `app/Http/Controllers/Api/V1/[Model]ApiController.php` | Endpoints REST heredando de `BaseApiController` con envelope `ApiResponse` y `JsonResource` |
| **API Resource** | `app/Http/Resources/[Model]Resource.php` | Serialización JSON pública ocultando campos internos (`user_id`, `deleted_at`) |
| **Form Request** | `app/Http/Requests/Web/[Model]Request.php` | Reglas de validación, `NormalizesEmailInput` y `Recaptcha` si aplica |
| **Vistas Blade** | `resources/views/[module]/` | Plantillas `index.blade.php`, `show.blade.php` con Tailwind CSS v4 y componentes de `COMPONENTS.md` |
| **Tests** | `tests/Feature/[Web\|Admin\|Api]/[Model]Test.php` | Tests sobre PostgreSQL 18 de rutas públicas, Filament CRUD, autorización y API |

---

## 3. Esquema de Base de Datos

**Tabla**: `[table_name]` (PostgreSQL 18+)

| Campo | Tipo | Nullable | Default | Descripción |
|-------|------|:--------:|:-------:|-------------|
| `id` | `bigint` | No | Auto-increment | Clave primaria |
| `slug` | `string(255)` | No | — | Slug único parcial (`WHERE deleted_at IS NULL`) para URLs amigables |
| `title` | `jsonb` | No | — | Título del registro traducible (`es`, `en`) |
| `content` | `jsonb` | Sí | `NULL` | Contenido HTML enriquecido o bloques modulares traducibles (saneado con `SanitizesHtmlContent`) |
| `image` | `string(512)` | Sí | `NULL` | Ruta relativa del archivo de imagen en disco público (`CleansUpStorageFiles`) |
| `status` | `string(20)` | No | `'draft'` | Estado de publicación (`App\Enums\ContentStatus`: `draft`, `published`) |
| `is_active` | `boolean` | No | `true` | Indicador de visibilidad global |
| `order` | `integer` | No | `0` | Orden de visualización (`0` a `2147483647`) |
| `user_id` | `bigint` | Sí | `NULL` | Clave foránea al usuario autor (`nullOnDelete`, `cascadeOnUpdate`) |
| `published_at` | `timestamp` | Sí | `NULL` | Fecha programada de publicación |
| `created_at` | `timestamp` | Sí | `NULL` | Fecha de creación del registro |
| `updated_at` | `timestamp` | Sí | `NULL` | Fecha de última modificación |
| `deleted_at` | `timestamp` | Sí | `NULL` | Fecha de eliminación lógica (`SoftDeletes`) |

### Índices y Restricciones
- `CREATE UNIQUE INDEX [table]_slug_unique ON [table] (slug) WHERE deleted_at IS NULL`
- `INDEX idx_[table]_status_active_published (status, is_active, published_at)`
- `INDEX idx_[table]_user_id (user_id)`
- `FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE`

---

## 4. Relaciones, Traits, Scopes y Métodos Relevantes

### Relaciones Eloquent
- `user(): BelongsTo<User, $this>`: Relación con el usuario autor (`BelongsToUser`).
- `categories(): BelongsToMany<Category, $this>`: Taxonomía compartida (si aplica).

### Traits Utilizados
- `HasTranslations`, `HasSlug`, `HasStatus`, `HasSeo`, `BelongsToUser`, `SanitizesHtmlContent`, `CleansUpStorageFiles`, `InvalidatesAdminDashboardCache`, `SoftDeletes`, `HasFactory`.

### Scopes Locales
- `scopePublished(Builder $query): Builder`: Filtra registros con `status = ContentStatus::Published`.
- `scopeActive(Builder $query): Builder`: Filtra registros con `is_active = true`.
- `scopePublishedAndActive(Builder $query): Builder`: Publicados, activos y con `published_at IS NULL OR published_at <= now()`.
- `scopeOrdered(Builder $query): Builder`: Ordena por `order ASC` o `published_at DESC`.

### Accessors y Métodos Auxiliares
- `imageUrl(): Attribute`: Resuelve dinámicamente `media_url($attributes['image'] ?? null)` (`$model->image_url`).
- `getSeoTitleText(): string`, `getSeoDescriptionText(): string`, `getSeoKeywordsText(): string`: Fallbacks dinámicos SEO según idioma activo.

---

## 5. Rutas Web y API

### Rutas Web Públicas (`routes/web.php`)
| Método | URI | Nombre de Ruta | Middleware | Descripción |
|--------|-----|----------------|------------|-------------|
| `GET` | `/[module]` | `[module].index` | `web` | Listado paginado con filtros |
| `GET` | `/[module]/{slug}` | `[module].show` | `web` | Vista detallada del registro (`404` si no está publicado y activo) |
| `POST` | `/[module]/action` | `[module].store` | `web`, `throttle:10,1` | Envíos públicos protegidos con reCAPTCHA v3 |

### Rutas API REST (`routes/api.php`)
| Método | URI | Nombre de Ruta | Middleware | Descripción |
|--------|-----|----------------|------------|-------------|
| `GET` | `/api/v1/[module]` | `api.v1.[module].index` | `api`, `throttle:60,1` | Listado paginado con envelope `{success, message, data, meta}` |
| `GET` | `/api/v1/[module]/{slug}` | `api.v1.[module].show` | `api`, `throttle:60,1` | Detalle del elemento (`[Model]Resource`) |
| `POST` | `/api/v1/[module]` | `api.v1.[module].store` | `auth:sanctum`, `ability:...`, `throttle:20,1` | Escritura protegida con Bearer token y alcance mínimo |

---

## 6. Configuración en Filament (`/admin`)

- **Resource**: `App\Filament\Admin\Resources\[Model]Resource`
- **Grupo de Navegación**: `__('filament.nav_content')`
- **Icono de Navegación**: `heroicon-o-document-text` (Heroicons v2)
- **Orden de Menú**: `navigationSort = 3`
- **Permisos y Políticas** (`[Model]Policy`):
  - `superadmin` y `admin` activos (`isActiveAdmin()`): gestión completa del recurso (`viewAny`, `view`, `create`, `update`, `delete`, `restore`, `forceDelete`).
  - `user`: sin acceso al panel `/admin`.

### Campos Principales del Formulario
- `ImageCropField::make16x9('image', '[module]')`: Subida con editor de recorte y procesamiento WebP/EXIF en servidor.
- `Tabs`: Pestañas bilingües (`es` / `en`) con `ContentFormComponents::primaryTranslatableText()` y `compactRichEditor()`.
- `ContentFormComponents::slugField()`: Slug normalizado con `Str::slug()` y unicidad `whereNull('deleted_at')`.
- `ContentFormComponents::seoSection()`: Sección SEO bilingüe colapsable.
- `Select::make('status')`: Opciones respaldadas por `App\Enums\ContentStatus`.

---

## 7. Contenido Gestionable

| Sección del Panel | Campos Editables | Soporte Multiidioma | Comportamiento en Frontend |
|-------------------|------------------|:-------------------:|----------------------------|
| **Datos Generales** | Título, Extracto, Contenido | Sí (`es`, `en`) | Muestra el texto según el locale de sesión vía `<x-content-blocks>` |
| **Multimedia** | Imagen principal (`16:9`), miniaturas automáticas | No | Renderizado con `media_url()` / `media_thumb_url()` y respaldo `images/default/default_1200x675.webp` |
| **Publicación** | Estado (`draft`/`published`), Activo, Fecha | No | Borradores, inactivos y fechas futuras devuelven HTTP `404` en la web pública |
| **SEO y Descubrimiento** | Meta title, Meta description, Keywords | Sí (`es`, `en`) | Inyectados en `<head>` (`SeoService`), `sitemap.xml` y `public/llms.txt` |

---

> Creado: 2026-08-26 · Última revisión: 2026-11-21
