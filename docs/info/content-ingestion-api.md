# Contrato API de Ingesta de Contenidos (`/api/v1/content`)

*Última actualización: 2026-11-23*

> Contrato REST versionado, tipado y extensible para subir contenidos en Markdown nativo e imágenes procesadas desde repositorios editoriales externos hacia cualquier instancia basada en Skeleton Laravel Project.

---

## 1. Resumen del Módulo

La API de ingesta (`/api/v1/content/*`) estandariza la publicación y sincronización remota de contenidos editoriales. Separa la validación de contrato (`StoreContentEntryRequest`, `UpdateContentEntryRequest`, `ContentEntryData`) del almacenamiento concreto mediante handlers registrables por colección (`ContentCollectionHandler`), permitiendo que el cliente reutilice exactamente el mismo flujo en el skeleton base (`blog`/`posts`, `pages`) y en proyectos derivados (`projects`, `news`, etc.).

---

## 2. Archivos Principales Involucrados

| Capa / Tipo | Ruta del Archivo | Responsabilidad Principal |
|-------------|------------------|---------------------------|
| **Configuración** | `config/content_ingestion.php` | Registro de colecciones, alias y política (`create` \| `ignore`) para categorías/tags desconocidos |
| **Contrato** | `app/Contracts/ContentCollectionHandler.php` | Interfaz común que implementa cada colección registrable |
| **DTO** | `app/DTOs/ContentEntryData.php` | Objeto `readonly` tipado con soporte para `locale` y control de campos presentes en `PATCH` |
| **Registro y Servicios** | `app/Services/ContentIngestion/ContentIngestionRegistry.php`, `TaxonomyResolver.php` | Resolución dinámica de colecciones/alias y sincronización ordenada de categorías y etiquetas |
| **Handlers** | `app/Services/ContentIngestion/Handlers/AbstractModelIngestionHandler.php`, `PostIngestionHandler.php`, `PageIngestionHandler.php` | Implementación base para `Post` (`blog`/`posts`) y `Page` (`pages`) |
| **FormRequests** | `app/Http/Requests/Api/V1/Content/{UploadContentMediaRequest,UpdateContentMediaRequest,ReplaceContentMediaRequest,BaseContentEntryRequest,StoreContentEntryRequest,UpdateContentEntryRequest}.php` | Validación estricta del contrato JSON, regla `ValidContentFile` y gestión multimedia |
| **Controladores API** | `app/Http/Controllers/Api/V1/ContentMediaApiController.php`, `ContentIngestionApiController.php` | Endpoints `/media`, `/media/{file}`, `/media/{file}/replace`, `/collections` y CRUD por `{collection}/{slug}` |
| **API Resources** | `app/Http/Resources/FileResource.php`, `SocialImageResource.php`, `ContentEntryResource.php` | Respuestas normalizadas con cobertura (`is_image`, 5 thumbnails), galería, archivos inline, categorías y tags |
| **Seguridad** | `app/Enums/TokenAbility.php` (`content:write`), `app/Http/Middleware/EnsureUserIsActiveAdmin.php`, `app/Console/Commands/CreateApiTokenCommand.php` | Autorización estricta para administradores activos |
| **Tests** | `tests/Feature/Api/ContentIngestionApiTest.php` | Cobertura completa de seguridad, flujo en 2 pasos, `409`, `PATCH` bilingüe, publicación y borrado |

---

## 3. Seguridad y Autenticación

Todos los endpoints bajo `/api/v1/content/*` exigen la cadena completa:
1. `auth:sanctum` con Bearer token válido.
2. `ability:content:write` (`TokenAbility::ContentWrite`, no asignable a usuarios estándar).
3. `admin.active` (`EnsureUserIsActiveAdmin`: verifica usuario activo, no eliminado y rol `admin` o `superadmin`).
4. Rate limiting (`throttle:30,1` en `/media`, `throttle:60,1` en el resto).

Emisión de tokens para automatización:
- Desde el panel `/admin/api-tokens` (`App\Filament\Admin\Pages\ApiTokens`).
- Desde CLI: `php artisan api:token:create admin@example.com "Sync Hub" --abilities=content:write`.

---

## 4. Flujo de Ingesta en 2 Pasos y Endpoints

```mermaid
flowchart LR
    A["1. Subir portada/inline/galería\nPOST /api/v1/content/media"] --> B["file_id + URL controlada\n/file/get/content/{id}/{name}"]
    B --> C["2. Consultar si existe\nGET /api/v1/content/{collection}/{slug}"]
    C -->|404| D["Crear entrada\nPOST /api/v1/content/{collection}"]
    C -->|200| E["Actualizar entrada\nPUT / PATCH /api/v1/content/{collection}/{slug}"]
```

| Método | Endpoint | Nombre | Respuestas |
|--------|----------|--------|------------|
| `GET` | `/api/v1/content/collections` | `api.v1.content.collections` | `200` |
| `POST` | `/api/v1/content/media` | `api.v1.content.media.store` | `201`, `422` |
| `PATCH` | `/api/v1/content/media/{file}` | `api.v1.content.media.update` | `200`, `403`, `422` |
| `POST` | `/api/v1/content/media/{file}/replace` | `api.v1.content.media.replace` | `200`, `403`, `422` |
| `GET` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.show` | `200` (incluye borradores), `404` |
| `POST` | `/api/v1/content/{collection}` | `api.v1.content.store` | `201`, `409` (slug duplicado), `422` |
| `PUT` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.update` | `200`, `404`, `422` |
| `PATCH` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.patch` | `200`, `404`, `422` |
| `DELETE` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.destroy` | `204` (`SoftDeletes`), `404` |

---

## 5. Contrato JSON de Entrada

```json
{
  "locale": "es",
  "slug": "guia-ejemplo-markdown",
  "title": "Guía de ejemplo",
  "type": "guide-novice",
  "status": "draft",
  "is_active": true,
  "featured": false,
  "description": "Resumen conciso para listados y SEO.",
  "content": "## Introducción\n\nCuerpo completo en **Markdown** puro.",
  "category": "antenas",
  "subcategory": "radiofrecuencia",
  "categories": ["lora", "hardware"],
  "tag": "lora",
  "tags": ["antenas", "dbi"],
  "cover_file_id": 41,
  "inline_file_ids": [42],
  "gallery": [
    { "file_id": 43, "alt": "Vista frontal", "caption": "Pie opcional", "position": 0 }
  ],
  "seo": {
    "title": "Título SEO opcional (fallback: title)",
    "description": "Descripción SEO opcional (fallback: description)",
    "keywords": "keywords opcionales (fallback: tag + tags)"
  },
  "published_at": "2026-11-23T10:00:00+01:00",
  "related_files": ["media/shared/diagrama.webp"],
  "extra": {}
}
```

### Reglas clave del contrato
- **Markdown nativo**: `content` se guarda como texto Markdown puro en la columna traducible sin conversión destructiva a HTML; al renderizar en Blade se aplica `MarkdownService::toSafeHtml()`.
- **Idiomas independientes**: `locale` (por defecto `"es"`) actualiza exclusivamente ese idioma sin sobrescribir el resto de traducciones almacenadas.
- **Taxonomía ordenada**: `category` recibe `is_primary = true, position = 0`; `subcategory` se enlaza como hija (`parent_id`) de `category` en `position = 1`; `categories[]` continúan en `position >= 2`. Lo mismo aplica a `tag` (`is_primary = true`) y `tags[]`.
- **Política configurable**: `CONTENT_INGESTION_UNKNOWN_CATEGORIES` y `CONTENT_INGESTION_UNKNOWN_TAGS` permiten elegir entre `'create'` (por defecto) o `'ignore'`.
- **Validación estricta de referencias (`ValidContentFile`)**: `cover_file_id` y `gallery.*.file_id` exigen que el `File` exista en BD y en disco, sea de tipo imagen y sea accesible para el actor autenticado; `inline_file_ids.*` admite también adjuntos no imagen (p. ej. PDF) respetando igualmente la autorización de archivos privados.

---

## 6. Cómo Añadir una Nueva Colección en Proyectos Derivados

Para habilitar por ejemplo `projects` o `news` en un proyecto clonado del skeleton:
1. Crea tu modelo usando `HasFiles`, `HasTags`, `HasSlug`, `HasStatus`, `HasSeo` y `HasTranslations`.
2. Crea `App\Services\ContentIngestion\Handlers\ProjectIngestionHandler` implementando `ContentCollectionHandler` (o heredando de `AbstractModelIngestionHandler` si comparte campos, añadiendo validación adicional en `extraRules()` para `extra.*`).
3. Registra la colección en `config/content_ingestion.php`:
   ```php
   'collections' => [
       'blog' => PostIngestionHandler::class,
       'pages' => PageIngestionHandler::class,
       'projects' => ProjectIngestionHandler::class,
   ],
   ```

---

> Creado: 2026-11-23 · Última revisión: 2026-11-23
