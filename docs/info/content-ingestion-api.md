# Contrato API de Ingesta de Contenidos (`/api/v1/content`)

*Última actualización: 2026-12-07*

> Contrato REST versionado, tipado y extensible para subir contenidos en Markdown nativo e imágenes procesadas desde repositorios editoriales externos hacia cualquier instancia basada en Skeleton Laravel Project.

---

## 1. Resumen del Módulo y Acceso al Contrato

La API de ingesta (`/api/v1/content/*`) estandariza la publicación y sincronización remota de contenidos editoriales. Separa la validación de contrato (`StoreContentEntryRequest`, `UpdateContentEntryRequest`, `ContentEntryData`) del almacenamiento concreto mediante handlers registrables por colección (`ContentCollectionHandler`), permitiendo reutilizar exactamente el mismo cliente en el skeleton base (`blog`/`posts`, `pages`) y en proyectos derivados (`projects`, `news`, etc.).

### Exportación automática del contrato (Scribe)

Cada instancia expone este mismo contrato de forma interactiva y descargable mediante **Scribe** (`config/scribe.php`, generado sin leer datos reales de BD):
- Documentación HTML interactiva: `GET /docs`
- Especificación OpenAPI `3.0.3`: `GET /docs.openapi`
- Colección Postman v2.1: `GET /docs.postman`

---

## 2. Seguridad, Cabeceras y Límites

Todos los endpoints bajo `/api/v1/content/*` exigen la cadena completa:
1. `Authorization: Bearer {token}` (`auth:sanctum`).
2. `ability:content:write` (`TokenAbility::ContentWrite`, no asignable a usuarios estándar).
3. `admin.active` (`EnsureUserIsActiveAdmin`: usuario activo, no eliminado y rol `admin` o `superadmin`).
4. Rate limiting por minuto:
   - `POST /api/v1/content/media`, `PATCH /api/v1/content/media/{file}`, `POST /api/v1/content/media/{file}/replace` y `DELETE /api/v1/content/media/{file}`: `throttle:30,1` (30 peticiones/min).
   - `GET /collections`, `GET/POST/PUT/PATCH/DELETE /api/v1/content/{collection}...`: `throttle:60,1` (60 peticiones/min).

Cabeceras requeridas en las peticiones del cliente:
- `Accept: application/json` (obligatoria para recibir errores JSON uniformes).
- `Authorization: Bearer {token}`.
- `Content-Type: application/json` en endpoints JSON, o `multipart/form-data` al subir binarios en `/media*`.

Emisión de tokens para automatización:
- Desde el panel `/admin/api-tokens` (`App\Filament\Admin\Pages\ApiTokens`).
- Desde CLI: `php artisan api:token:create admin@example.com "Sync Hub" --abilities=content:write`.

---

## 3. Flujo de Ingesta en 2 Pasos y Mapa de Endpoints

```mermaid
flowchart LR
    A["1. Subir portada/inline/galería\nPOST /api/v1/content/media"] --> B["file_id + URL controlada\n/file/get/content/{id}/{name}"]
    B --> C["2. Consultar si existe\nGET /api/v1/content/{collection}/{slug}"]
    C -->|404| D["Crear entrada\nPOST /api/v1/content/{collection}"]
    C -->|200| E["Actualizar entrada\nPUT / PATCH /api/v1/content/{collection}/{slug}"]
```

| Método | Endpoint | Nombre | Throttle | Respuestas |
|--------|----------|--------|----------|------------|
| `GET` | `/api/v1/content/collections` | `api.v1.content.collections` | `60/min` | `200`, `401`, `403` |
| `POST` | `/api/v1/content/media` | `api.v1.content.media.store` | `30/min` | `201` (`200` si `deduplicate=true`), `401`, `403`, `422` |
| `GET` | `/api/v1/content/media/{file}` | `api.v1.content.media.show` | `60/min` | `200`, `401`, `403`, `404` |
| `PATCH` | `/api/v1/content/media/{file}` | `api.v1.content.media.update` | `30/min` | `200`, `401`, `403`, `404`, `422` |
| `POST` | `/api/v1/content/media/{file}/replace` | `api.v1.content.media.replace` | `30/min` | `200`, `401`, `403`, `404`, `422` |
| `DELETE` | `/api/v1/content/media/{file}` | `api.v1.content.media.destroy` | `30/min` | `204`, `401`, `403`, `404` |
| `GET` | `/api/v1/content/{collection}` | `api.v1.content.index` | `60/min` | `200` (paginado, incluye borradores), `401`, `403`, `404`, `422` |
| `GET` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.show` | `60/min` | `200` (incluye borradores), `401`, `403`, `404`, `422` (`locale` inválido) |
| `POST` | `/api/v1/content/{collection}` | `api.v1.content.store` | `60/min` | `201`, `401`, `403`, `404`, `409`, `422` |
| `PUT` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.update` | `60/min` | `200`, `401`, `403`, `404`, `422` |
| `PATCH` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.patch` | `60/min` | `200`, `401`, `403`, `404`, `422` |
| `DELETE` | `/api/v1/content/{collection}/{slug}` | `api.v1.content.destroy` | `60/min` | `204` (`SoftDeletes`), `401`, `403`, `404` |

---

## 4. Contrato de Multimedia (`/api/v1/content/media*`)

### 4.1 Subida (`POST /api/v1/content/media` — `multipart/form-data`)

| Campo | Tipo | Obligatorio | Reglas / Límites | Defecto / Notas |
|-------|------|:-----------:|------------------|-----------------|
| `file` | `file` | ✅ | Máx. `20480` KB (`20 MB`), máx. `40 MP` (`File::MAX_SOURCE_PIXELS`) y `12.000 px` por lado (`File::MAX_SOURCE_DIMENSION`). MIME permitidos (`File::SAFE_MIMES`): `image/jpeg`, `image/pjpeg`, `image/png`, `image/gif`, `image/webp`, `image/bmp`, `image/x-ms-bmp`, `image/x-windows-bmp`, `image/heic`, `image/heif`, `image/heic-sequence`, `image/heif-sequence`, `image/avif` (requieren Imagick con `libheif` y límites de recursos) y `application/pdf`. Bloquea SVG/HTML. | Convierte imágenes compatibles a WebP hasta 1080p, elimina EXIF/GPS y genera 5 miniaturas (`micro` 50, `small` 160, `medium` 320, `normal` 640, `large` 1280 sin upscaling). |
| `module` | `string` | ❌ | `max:64`, `regex:/^[a-z0-9_-]+$/` | `'content'` |
| `alt` | `string` | ❌ | `nullable`, `max:255` | `null` |
| `title` | `string` | ❌ | `nullable`, `max:255` | `null` |
| `is_private` | `boolean` | ❌ | `nullable`, `boolean` (normaliza `"true"`/`"false"` en `multipart/form-data`) | `false` (disco `public`; si `true`, disco `local` protegido por `FilePolicy`) |
| `deduplicate` | `boolean` | ❌ | `nullable`, `boolean` (normaliza `"true"`/`"false"` en `multipart/form-data`) | `false`; si `true` y coincide `sha256` en mismo `module` y privacidad accesible, devuelve `200` con el `File` existente de menor `id` |

### 4.2 Consulta, edición de metadatos y borrado (`/api/v1/content/media/{file}`)

- `GET /api/v1/content/media/{file}`: devuelve `FileResource` (`403` si es privado sin permisos).
- `PATCH /api/v1/content/media/{file}`: actualiza `alt` (`nullable|string|max:255`) y `title` (`nullable|string|max:255`) sin reescribir el archivo en disco; enviar `null` limpia explícitamente el campo. Requiere `can('update', $file)`.
- `DELETE /api/v1/content/media/{file}`: elimina registro, miniaturas y archivos físicos en disco tras confirmar transacción (`204 No Content`). Requiere `can('delete', $file)`.

### 4.3 Reemplazo in-place (`POST /api/v1/content/media/{file}/replace` — `multipart/form-data`)

| Campo | Tipo | Obligatorio | Reglas / Límites | Notas |
|-------|------|:-----------:|------------------|-------|
| `file` | `file` | ✅ | Máx. `20480` KB (`20 MB`), máx. `40 MP` / `12.000 px`. Solo imágenes convertibles (`WEBP_CONVERTIBLE_MIMES` + `IMAGICK_ONLY_MIMES`) sobre un `File` destino reemplazable (`File::isResizableImage()`, excluye GIF y PDF). | Sustituye píxeles y regenera las 5 miniaturas de forma atómica (con respaldo/restauración de maestro y miniaturas ante rollback) manteniendo exactamente el mismo `id` y las URLs `/file/get/...` ya incrustadas en Markdown. Requiere `can('update', $file)`. |

### 4.4 Respuesta estándar de archivo (`FileResource`)

```json
{
  "success": true,
  "message": "Archivo multimedia subido correctamente.",
  "data": {
    "id": 42,
    "module": "blog",
    "name": "01jdemoulidwebp.webp",
    "original_name": "portada.png",
    "mime_type": "image/webp",
    "is_image": true,
    "extension": "webp",
    "size": 48210,
    "width": 1280,
    "height": 720,
    "alt": "Diagrama de antena LoRa",
    "title": "Esquema RF 868 MHz",
    "is_private": false,
    "url": "https://tu-dominio.test/file/get/blog/42/01jdemoulidwebp.webp",
    "download_url": "https://tu-dominio.test/file/download/blog/42/01jdemoulidwebp.webp",
    "thumbnails": {
      "micro": "https://tu-dominio.test/file/thumbnail/get/blog/1/01jdemoulidwebp.webp",
      "small": "https://tu-dominio.test/file/thumbnail/get/blog/2/01jdemoulidwebp.webp",
      "medium": "https://tu-dominio.test/file/thumbnail/get/blog/3/01jdemoulidwebp.webp",
      "normal": "https://tu-dominio.test/file/thumbnail/get/blog/4/01jdemoulidwebp.webp",
      "large": "https://tu-dominio.test/file/thumbnail/get/blog/5/01jdemoulidwebp.webp"
    },
    "created_at": "2026-11-23T12:00:00.000000Z"
  },
  "meta": null
}
```

---

## 5. Contrato de Entradas (`POST`, `PUT`, `PATCH /api/v1/content/{collection}...`)

### 5.1 Tabla campo a campo

| Campo | Tipo | `POST` | `PUT` | `PATCH` | Reglas / Límites | Defecto / Comportamiento |
|-------|------|:------:|:-----:|:-------:|------------------|--------------------------|
| `locale` | `string` | ❌ | ❌ | ❌ | En `config('locales.available')` (`es`, `en`) | `'es'`. Solo actualiza el idioma indicado; preserva el resto de traducciones. |
| `slug` | `string` | ✅ | ❌ | ❌ | `max:255`, `regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/` | Único por colección. En `POST` si existe devuelve `409 Conflict`. |
| `title` | `string` | ✅ | ✅ | ◐ | `max:255` (`sometimes` en `PATCH`) | Guardado en `title.{locale}`. |
| `type` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:64` | Subtipo editorial opcional (`guide-novice`, `tech-news`, etc.). |
| `status` | `string` | ❌ | ❌ | ❌ | `draft` \| `published` (`ContentStatus`) | `'draft'` al crear; en `PUT`/`PATCH` solo se modifica cuando no es `null`. |
| `is_active` | `boolean` | ❌ | ❌ | ❌ | `nullable`, `boolean` | `true` al crear. |
| `featured` | `boolean` | ❌ | ❌ | ❌ | `nullable`, `boolean` | `false` al crear. |
| `description` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:1000` | Se mapea a `excerpt.{locale}` y sirve de fallback para `seo.description`. |
| `content` | `string` | ✅ | ✅ | ◐ | Cadena Markdown (`sometimes` en `PATCH`) | Se almacena en `content.{locale}` en Markdown nativo; se renderiza seguro con `MarkdownService::toSafeHtml()`. |
| `category` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:100` | Categoría principal (`is_primary = true`, `position = 0`). |
| `subcategory` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:100` | Categoría secundaria (`position = 1`); si se crea nueva hereda `parent_id` de `category` (nunca reparenta categorías existentes). |
| `categories` | `string[]` | ❌ | ❌ | ❌ | `array`, `max:20`; cada ítem `string`, `max:100` | Categorías adicionales ordenadas desde `position >= 2`. |
| `tag` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:100` | Etiqueta principal (`is_primary = true`, `position = 0`). |
| `tags` | `string[]` | ❌ | ❌ | ❌ | `array`, `max:30`; cada ítem `string`, `max:100` | Etiquetas adicionales desde `position >= 1`. |
| `cover_file_id` | `int` | ❌ | ❌ | ❌ | `nullable`, `integer`, `ValidContentFile(requireImage: true)` | Debe existir en BD y disco, ser imagen y ser accesible por el actor (`role = 'cover'`). |
| `inline_file_ids` | `int[]` | ❌ | ❌ | ❌ | `array`, `max:50`; ítems `integer`, `ValidContentFile(requireImage: false)` | Archivos referenciados dentro del Markdown (`role = 'inline'`); admite imágenes y PDFs. |
| `gallery` | `object[]` | ❌ | ❌ | ❌ | `array`, `max:30` | Galería ordenada (`role = 'gallery'`). |
| `gallery.*.file_id` | `int` | ✅* | ✅* | ✅* | `integer`, `ValidContentFile(requireImage: true)` (*si se envía `gallery`) | Debe existir en BD/disco, ser imagen y ser accesible por el actor. |
| `gallery.*.alt` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:255` | Texto alternativo guardado en pivote `fileables.alt`. |
| `gallery.*.caption` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:500` | Pie de foto en `fileables.caption`. |
| `gallery.*.position` | `int` | ❌ | ❌ | ❌ | `nullable`, `integer`, `min:0`, `max:1000` | Índice de orden en la galería. |
| `youtube_url` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:255`, `YouTubeUrl::VALIDATION_REGEX` | URL opcional de vídeo de YouTube (`watch?v=`, `youtu.be/`, `embed/`, `shorts/`). Se expone también como `youtube_embed_url` (`youtube-nocookie.com`). |
| `seo` | `object` | ❌ | ❌ | ❌ | `nullable`, `array` | Metadatos SEO por `locale`. En `PATCH` solo se modifican las subclaves `seo.*` enviadas explícitamente. |
| `seo.title` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:160` | Fallback automático en `POST`/`PUT` y `HasSeo` a `title` del idioma activo. |
| `seo.description` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:320` | Fallback automático en `POST`/`PUT` y `HasSeo` a `excerpt` del idioma activo. |
| `seo.keywords` | `string` | ❌ | ❌ | ❌ | `nullable`, `max:255` | Fallback en `POST`/`PUT` a lista `tag` + `tags`. |
| `published_at` | `datetime` | ❌ | ❌ | ❌ | `nullable`, `date` (ISO 8601, normalizado a `config('app.timezone')`) | `null` por defecto (`HasStatus::publishedAndActive()` exige `<= now()` si está informada). |
| `created_at` | `datetime` | ❌ | — | — | `nullable`, `date` (ISO 8601, normalizado a `config('app.timezone')`) | Fecha de origen opcional **solo en `POST`** (inmutable tras creación). |
| `updated_at` | `datetime` | ❌ | ❌ | ❌ | `nullable`, `date` (ISO 8601, normalizado a `config('app.timezone')`) | Fecha de edición origen opcional aplicada tanto en `POST` como en `PUT`/`PATCH`. |
| `related_files` | `string[]` | ❌ | ❌ | ❌ | `array`, `max:50`; cada ítem `string`, `max:255` | Metadato declarativo auxiliar de rutas de origen expuesto en `ContentEntryData::$relatedFiles` para handlers derivados (los handlers base `blog`/`pages` no crean columna adicional). |
| `extra` | `object` | ❌ | ❌ | ❌ | `nullable`, `array` | Espacio reservado para campos específicos (`extra.*`) de colecciones derivadas. |

### 5.2 Listado paginado de sincronización (`GET /api/v1/content/{collection}`)

Permite consultar todo el índice de una colección (incluyendo borradores e inactivas) ordenado por `updated_at DESC, id DESC`:
- Query params opcionales: `per_page` (`1..100`, defecto `25`), `status` (`draft|published`), `locale` (`es|en`), `updated_since` (fecha ISO 8601) y `q` (búsqueda sobre `slug` o `title.{locale}`).
- Cada ítem devuelve resumen compacto: `collection`, `id`, `slug`, `type`, `locale`, `available_locales`, `title`, `status`, `is_active`, `featured`, `public_url`, `published_at`, `created_at`, `updated_at` junto con `meta` de paginación.

### 5.3 Mapeo directo desde Frontmatter Markdown

Un script publicador externo que lea entradas en Markdown con frontmatter YAML traduce 1:1 sus metadatos al JSON del contrato:

| Clave en Frontmatter | Campo JSON del Contrato | Transformación recomendada en el cliente |
|----------------------|-------------------------|------------------------------------------|
| `title`, `slug`, `type`, `description`, `locale`, `status`, `featured`, `youtube_url`, `published_at` | Igual nombre | Directo |
| `category`, `subcategory`, `categories` | `category`, `subcategory`, `categories` | Enviar como strings/array manteniendo la principal en `category` |
| `tag`, `tags` | `tag`, `tags` | Enviar como strings/array |
| `seo_title`, `seo_description`, `seo_keywords` | `seo.title`, `seo.description`, `seo.keywords` | Agrupar bajo `seo` |
| Imagen de portada local + imágenes del Markdown | `cover_file_id`, `inline_file_ids`, `gallery` | Subir antes vía `POST /api/v1/content/media`, sustituir las rutas locales en el Markdown por `data.url` devuelta y enviar los `data.id` |
| Cuerpo Markdown sin frontmatter | `content` | Enviar en bruto sin convertir a HTML |

### 5.4 Ejemplo JSON completo de entrada (`POST / PUT`)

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
  "content": "## Introducción\n\nCuerpo completo en **Markdown** puro.\n\n![Esquema](https://tu-dominio.test/file/get/blog/42/esquema.webp)",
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
  "youtube_url": "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
  "seo": {
    "title": "Guía de ejemplo | Mi Web",
    "description": "Resumen conciso para listados y SEO.",
    "keywords": "lora, antenas, dbi"
  },
  "published_at": "2026-11-23T10:00:00+01:00",
  "related_files": ["media/shared/diagrama.webp"],
  "extra": {}
}
```

### 5.5 Respuesta de entrada (`ContentEntryResource`) y errores HTTP

Todas las respuestas exitosas usan el envelope estándar de `ApiResponse`:

```json
{
  "success": true,
  "message": "Entrada creada correctamente.",
  "data": {
    "collection": "blog",
    "id": 1,
    "slug": "guia-ejemplo-markdown",
    "type": "guide-novice",
    "locale": "es",
    "available_locales": ["es"],
    "title": "Guía de ejemplo",
    "description": "Resumen conciso para listados y SEO.",
    "content": "## Introducción\n\nCuerpo completo en **Markdown** puro.",
    "status": "draft",
    "is_active": true,
    "featured": false,
    "public_url": "https://tu-dominio.test/blog/guia-ejemplo-markdown",
    "youtube_url": "https://www.youtube.com/watch?v=dQw4w9WgXcQ",
    "youtube_embed_url": "https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ",
    "cover": { "id": 41, "is_image": true, "url": "...", "thumbnails": { "micro": "...", "small": "...", "medium": "...", "normal": "...", "large": "..." } },
    "gallery": [],
    "inline_files": [],
    "categories": [],
    "tags": [],
    "seo": {
      "title": "Guía de ejemplo | Mi Web",
      "description": "Resumen conciso para listados y SEO.",
      "keywords": "lora, antenas, dbi"
    },
    "published_at": "2026-11-23T09:00:00.000000Z",
    "created_at": "2026-11-23T12:00:00.000000Z",
    "updated_at": "2026-11-23T12:00:00.000000Z"
  },
  "meta": null
}
```

| Código HTTP | Cuándo ocurre | Estructura de respuesta |
|-------------|---------------|-------------------------|
| `200 OK` | `GET /collections`, `GET /{collection}`, `GET /{collection}/{slug}`, `PUT/PATCH /{collection}/{slug}`, `POST /media` (deduplicado), `GET/PATCH /media/{file}`, `POST /media/{file}/replace` | `{"success": true, "message": "...", "data": ..., "meta": ...}` |
| `201 Created` | `POST /media` (nuevo), `POST /{collection}` | `{"success": true, "message": "...", "data": ..., "meta": null}` |
| `204 No Content` | `DELETE /{collection}/{slug}`, `DELETE /media/{file}` | Cuerpo vacío |
| `401 Unauthorized` | Token ausente, inválido o revocado | `{"success": false, "message": "...", "data": null, "meta": null}` |
| `403 Forbidden` | Token sin `content:write`, usuario no admin/inactivo o sin permiso sobre `File` | `{"success": false, "message": "...", "data": null, "meta": null}` |
| `404 Not Found` | Colección inexistente, entrada no encontrada o `{file}` inexistente | `{"success": false, "message": "...", "data": null, "meta": null}` |
| `405 Method Not Allowed` | Verbo HTTP no permitido (p. ej. `POST /collections` o `PUT /media/{file}`) | `{"success": false, "message": "...", "data": null, "meta": null}` |
| `409 Conflict` | `POST /{collection}` con un `slug` que ya existe (usar `PUT` o `PATCH`) | `{"success": false, "message": "Ya existe una entrada con ese slug en la colección indicada.", "data": null, "meta": null}` |
| `422 Unprocessable Entity` | Fallo de validación de contrato (incl. `?locale=` inválido en `index`/`show`) o archivo rechazado | `{"success": false, "message": "...", "data": null, "meta": null, "errors": {"campo": ["..."]}}` |
| `429 Too Many Requests` | Límite `throttle` superado | `{"success": false, "message": "...", "data": null, "meta": null}` + `Retry-After` |

---

## 6. Ejemplos `curl` listos para copiar

```bash
BASE_URL="https://tu-proyecto.test"
TOKEN="1|tu_token_con_content_write"

# 1. Descubrir colecciones y listar inventario paginado para sincronización incremental
curl -sS "$BASE_URL/api/v1/content/collections" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

curl -sS "$BASE_URL/api/v1/content/blog?status=draft&updated_since=2026-11-01T00:00:00Z&per_page=50" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# 2. Subir portada (añadir deduplicate=true para reutilizar SHA-256 idéntico con HTTP 200)
curl -sS -X POST "$BASE_URL/api/v1/content/media" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -F "file=@./portada.jpg" \
  -F "module=blog" \
  -F "alt=Portada de ejemplo"

# 3. Comprobar si la entrada existe (200 = existe, 404 = crear con POST)
curl -sS "$BASE_URL/api/v1/content/blog/guia-ejemplo-markdown" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# 4. Crear entrada en borrador (POST; devuelve 409 si el slug ya existe)
curl -sS -X POST "$BASE_URL/api/v1/content/blog" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d @entry.json

# 5. Añadir traducción inglesa sin sobrescribir español (PATCH parcial)
curl -sS -X PATCH "$BASE_URL/api/v1/content/blog/guia-ejemplo-markdown" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"locale":"en","title":"Sample Guide","description":"Short summary.","content":"## Introduction\n\nEnglish Markdown."}'

# 6. Publicar la entrada actualizando el idioma completo (PUT)
curl -sS -X PUT "$BASE_URL/api/v1/content/blog/guia-ejemplo-markdown" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d @entry-published.json

# 7. Actualizar alt/title de un File o sustituir la imagen sin cambiar su file_id
curl -sS -X PATCH "$BASE_URL/api/v1/content/media/41" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"alt":"Portada revisada"}'

curl -sS -X POST "$BASE_URL/api/v1/content/media/41/replace" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -F "file=@./portada-v2.png"

# 8. Eliminar lógicamente (SoftDeletes)
curl -sS -X DELETE "$BASE_URL/api/v1/content/blog/guia-ejemplo-markdown" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

---

## 7. Arquitectura Interna en Skeleton Laravel Project

### Archivos principales involucrados

| Capa / Tipo | Ruta del Archivo | Responsabilidad Principal |
|-------------|------------------|---------------------------|
| **Configuración** | `config/content_ingestion.php` | Registro de colecciones, alias y política (`create` \| `ignore`) para categorías/tags desconocidos |
| **Contrato** | `app/Contracts/ContentCollectionHandler.php` | Interfaz común que implementa cada colección registrable |
| **DTO** | `app/DTOs/ContentEntryData.php` | Objeto `readonly` tipado con soporte para `locale` y control de campos presentes en `PATCH` |
| **Registro y Servicios** | `app/Services/ContentIngestion/ContentIngestionRegistry.php`, `TaxonomyResolver.php` | Resolución dinámica de colecciones/alias y sincronización ordenada de categorías y etiquetas |
| **Handlers** | `app/Services/ContentIngestion/Handlers/AbstractModelIngestionHandler.php`, `PostIngestionHandler.php`, `PageIngestionHandler.php` | Implementación base para `Post` (`blog`/`posts`) y `Page` (`pages`) |
| **FormRequests** | `app/Http/Requests/Api/V1/Content/{UploadContentMediaRequest,UpdateContentMediaRequest,ReplaceContentMediaRequest,BaseContentEntryRequest,StoreContentEntryRequest,UpdateContentEntryRequest}.php` | Validación estricta + `bodyParameters()` para Scribe/OpenAPI y regla `ValidContentFile` |
| **Controladores API** | `app/Http/Controllers/Api/V1/ContentMediaApiController.php`, `ContentIngestionApiController.php` | Endpoints `/media*`, `/collections` y CRUD por `{collection}/{slug}` |
| **API Resources** | `app/Http/Resources/FileResource.php`, `SocialImageResource.php`, `ContentEntryResource.php`, `CategoryResource.php`, `TagResource.php` | Respuestas normalizadas con cobertura (`is_image`, 5 thumbnails), galería, archivos inline, categorías y tags localizados según `?locale=` |
| **Seguridad** | `app/Enums/TokenAbility.php` (`content:write`), `app/Http/Middleware/EnsureUserIsActiveAdmin.php`, `app/Console/Commands/CreateApiTokenCommand.php` | Autorización estricta para administradores activos |
| **Tests** | `tests/Feature/Api/ContentIngestionApiTest.php` | Cobertura completa de seguridad, flujo en 2 pasos, `409`, `PATCH` bilingüe, publicación y borrado |

### Reglas internas clave

- **Política configurable de taxonomías**: `CONTENT_INGESTION_UNKNOWN_CATEGORIES` y `CONTENT_INGESTION_UNKNOWN_TAGS` permiten elegir entre `'create'` (por defecto) o `'ignore'`.
- **Taxonomía ordenada y segura**: `category` recibe `is_primary = true, position = 0`; `subcategory` hereda `parent_id` de `category` en `position = 1` únicamente cuando es nueva (nunca reparenta categorías ya existentes); `categories[]` continúan en `position >= 2`. Lo mismo aplica a `tag` (`is_primary = true`) y `tags[]`. Al auto-crear, se conservan tildes, mayúsculas y puntuación del texto limpio (p. ej. `Programación`, `Node.js`, `C++`) humanizando solo slugs kebab-case ASCII puros.
- **Validación estricta de referencias (`ValidContentFile`)**: `cover_file_id` y `gallery.*.file_id` exigen que el `File` exista en BD y en disco, sea de tipo imagen y sea accesible para el actor autenticado; `inline_file_ids.*` admite también adjuntos no imagen (p. ej. PDF) respetando igualmente la autorización de archivos privados.

### Cómo añadir una nueva colección en proyectos derivados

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

> Creado: 2026-11-23 · Última revisión: 2026-12-07
