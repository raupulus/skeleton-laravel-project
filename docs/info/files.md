# Módulo: Archivos y Miniaturas (`files`)

*Última actualización: 2026-12-07*

> Módulo transversal para subida segura, conversión a WebP sin metadatos EXIF/GPS, generación de miniaturas en 5 anchos cerrados, vinculación polimórfica (`fileables`) y servicio controlado con soporte público/privado.

---

## 1. Resumen del Módulo

El módulo `files` centraliza la gestión de archivos e imágenes asociadas a contenidos (`Post`, `Page` y módulos derivados) mediante relación polimórfica. Valida los archivos subidos contra una lista estricta en código (`File::SAFE_MIMES`), rota y reescala imágenes hasta 1080p en WebP limpio de metadatos, genera miniaturas automáticas y expone rutas web controladas con protección de propiedad e imágenes genéricas de respaldo.

---

## 2. Archivos Principales Involucrados

| Capa / Tipo | Ruta del Archivo | Responsabilidad Principal |
|-------------|------------------|---------------------------|
| **Modelos** | `app/Models/File.php`, `app/Models/FileThumbnail.php` | Definición de constantes de seguridad, miniaturas y limpieza física tras `DB::afterCommit()` |
| **Servicio** | `app/Services/FileStorageService.php` | Validación MIME con `finfo` (incl. HEIC/AVIF con Imagick), orientación EXIF, doble capa de limpieza (`File::stripMetadata()`), conversión WebP, generación de thumbnails, edición de metadatos y reemplazo in-place (`replaceImage`) |
| **Traits** | `app/Traits/HasFiles.php`, `app/Traits/HasGenericImages.php` | Relación polimórfica (`cover`, `gallery`, `inline`, `attachment`) y catálogo de imágenes genéricas |
| **Migración** | `database/migrations/2026_11_23_000010_create_files_tables.php` | Tablas `files`, `file_thumbnails` y `fileables` en PostgreSQL 18 |
| **Factories** | `database/factories/FileFactory.php`, `database/factories/FileThumbnailFactory.php` | Factorías para tests con estado `private()` |
| **Policy** | `app/Policies/FilePolicy.php` | Control de lectura de privados, edición y borrado respetando la frontera `Admin` vs `SuperAdmin` |
| **Controladores Web** | `app/Http/Controllers/Web/FileController.php`, `app/Http/Controllers/Web/FileThumbnailController.php` | Servicio controlado, descarga con nombre original, resize cerrado y borrado |
| **Comandos** | `app/Console/Commands/PruneOrphanFilesCommand.php` | Comando `files:prune-orphans` (programado diario `04:15`) para podar huérfanos sin fila en `fileables` |
| **Filament** | `app/Filament/Admin/Resources/FileResource.php` | Biblioteca administrativa de archivos (`/admin/files`) para editar `alt`/`title` y eliminar respetando `FilePolicy` |
| **Imágenes genéricas** | `public/images/default/errors/*.webp` | Marcadores de respaldo (`not_found`, `not_authorized`, `not_image`, `error`) |
| **Tests** | `tests/Unit/Services/FileStorageServiceTest.php`, `tests/Feature/Web/FileServingTest.php` | Cobertura de almacenamiento WebP, MIME, privacidad, resize y borrado |

---

## 3. Esquema de Base de Datos

**Tablas**: `files`, `file_thumbnails`, `fileables` (PostgreSQL 18+)

| Tabla | Campos Clave | Notas |
|-------|--------------|-------|
| `files` | `id`, `user_id`, `disk` (`public`/`local`), `module`, `path`, `name`, `original_name`, `mime_type`, `extension`, `sha256`, `size`, `width`, `height`, `alt`, `title`, `is_private` | `user_id` con `nullOnDelete()`; índices en `['module', 'id']`, `user_id`, `is_private`, `sha256` |
| `file_thumbnails` | `id`, `file_id`, `key`, `disk`, `module`, `path`, `name`, `mime_type`, `width`, `height`, `size` | `cascadeOnDelete()` desde `files`; único `(file_id, key)` |
| `fileables` | `id`, `file_id`, `fileable_type`, `fileable_id`, `role`, `position`, `alt`, `caption` | Roles: `cover`, `gallery`, `inline`, `attachment`; único `(file_id, fileable_type, fileable_id, role)` |

---

## 4. Relaciones, Traits, Scopes y Métodos Relevantes

- **`File::MAX_SOURCE_PIXELS` (`40_000_000`) y `File::MAX_SOURCE_DIMENSION` (`12_000`)**: Protección previa a la decodificación contra *decompression bombs* mediante `File::exceedsPixelLimit()`, aplicada en `FileStorageService` (GD, GIF y `pingImage($path.'[0]')` en Imagick con límites de recursos de 256 MB RAM / 512 MB mapa-disco / 15 s) e `ImageProcessingService` (Filament).
- **`FileStorageService::replaceImage()` y `findReusableDuplicate()`**: Exige `File::isResizableImage()` (excluye GIF/PDF para no alterar extensión ni URL), respalda maestro y miniaturas sobrescritas para rollback atómico en disco preservando el MIME previo, y ordena candidatos duplicados de forma determinista (`orderBy('id')`).
- **`File::THUMBNAIL_WIDTHS`**: `micro` (50px), `small` (160px), `medium` (320px), `normal` (640px), `large` (1280px). No realiza upscaling sobre imágenes más pequeñas.
- **`File::SAFE_MIMES`**: `image/jpeg`, `image/pjpeg`, `image/png`, `image/gif`, `image/webp`, `image/bmp`, `image/x-ms-bmp`, `image/x-windows-bmp`, `image/heic`, `image/heif`, `image/heic-sequence`, `image/heif-sequence`, `image/avif` (requieren Imagick con `libheif`) y `application/pdf` (bloquea SVG y HTML).
- **`File::thumbnailModel(string $key)` y `thumbnailsMap()`**: Desciende al mayor tamaño menor disponible si no existe la clave solicitada y expone siempre las 5 claves estándar para imágenes.
- **`HasFiles`**: Proveedor de `files()`, `coverFile()`, `galleryFiles()`, `inlineFiles()`, `syncCoverFile()`, `syncGalleryFiles()`, `syncInlineFiles()` para `Post`, `Page` y modelos derivados. Integrado también en `SeoService` (`og:image:width`, `og:image:height`, `og:image:type`) y `SocialImageResource`.

---

## 5. Rutas Web y API

### Rutas Web (`routes/web.php`)
| Método | URI | Nombre de Ruta | Middleware | Descripción |
|--------|-----|----------------|------------|-------------|
| `GET` | `/file/get/{module}/{id}/{slug?}` | `file.get` | `web` | Sirve archivo público o privado autorizado (`403`/`404` con imagen genérica) |
| `GET` | `/file/download/{module}/{id}/{slug?}` | `file.download` | `web` | Descarga con `original_name` manteniendo control de privacidad |
| `GET` | `/file/resize/{module}/{id}/{width}/{slug?}` | `file.resize` | `web`, `throttle:60,1` | Redimensiona contra catálogo cerrado y cachea variante en disco |
| `GET` | `/file/thumbnail/get/{module}/{id}/{slug?}` | `file.thumbnail.get` | `web` | Sirve miniatura heredando privacidad del `File` padre |
| `DELETE` | `/file/{id}` | `file.destroy` | `auth`, `throttle:30,1` | Elimina registro, miniaturas y archivos físicos en disco |

### Rutas API (`routes/api.php`)
- `POST /api/v1/content/media` (`api.v1.content.media.store`): subida autenticada con `content:write` y `admin.active` (admite `deduplicate=true` por SHA-256).
- `GET /api/v1/content/media/{file}` (`api.v1.content.media.show`): consulta de metadatos y miniaturas.
- `PATCH /api/v1/content/media/{file}` (`api.v1.content.media.update`): actualización de `alt` y `title` sin tocar disco (acepta `null` para limpiar).
- `POST /api/v1/content/media/{file}/replace` (`api.v1.content.media.replace`): reemplazo in-place manteniendo el mismo `file_id` y URLs (ver [content-ingestion-api.md](content-ingestion-api.md)).
- `DELETE /api/v1/content/media/{file}` (`api.v1.content.media.destroy`): borrado autorizado (`204 No Content`).

---

## 6. Configuración en Filament (`/admin`)

`FileResource` (`/admin/files`, grupo Media) permite inspeccionar archivos, editar `alt`/`title` y eliminar registros bajo `FilePolicy`. Por su parte, `PostResource` y `PageResource` utilizan `ImageCropField::makeFileRecord16x9('cover_file_id')` junto al trait `SyncsCoverFileUpload` (`CreatePost`, `EditPost`, `CreatePage`, `EditPage`), almacenando las portadas directamente en `files` (`role = 'cover'`) con precarga visual de registros existentes (`asFileRecord`), mientras `Category`, `Slide`, `Section` y `User` conservan `ImageCropField::make16x9()`/`make8x12()`/`make4x3()`.

---

## 7. Contenido Gestionable

- **Imágenes públicas**: Servidas con `Cache-Control: public, max-age=300, must-revalidate` y cabecera `ETag` con soporte `If-None-Match` (`304 Not Modified`).
- **Imágenes privadas (`is_private = true`)**: Almacenadas en disco `local` (`storage/app/private`) y servidas con `Cache-Control: private, max-age=300, must-revalidate` y `ETag` únicamente al propietario (`user_id`) o administradores activos (`admin`/`superadmin`).

---

> Creado: 2026-11-23 · Última revisión: 2026-12-07
