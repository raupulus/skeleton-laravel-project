# Changelog

*Última actualización: 2026-11-23*

Todos los cambios relevantes de **Skeleton Laravel Project** se documentan en este archivo siguiendo el formato [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/).

---

## [Unreleased]

### Añadido
- Módulo polimórfico `files` + `file_thumbnails` + `fileables` con conversión segura a WebP sin EXIF/GPS (incluyendo soporte HEIC/HEIF/AVIF vía Imagick), 5 anchos de miniatura (`micro`, `small`, `medium`, `normal`, `large`), imágenes genéricas de respaldo y rutas `/file/{get,download,resize,thumbnail/get}` con control de privacidad (`FilePolicy`).
- Soporte nativo de **Markdown** en `Post` y `Page` (`MarkdownService::toSafeHtml()`, `MarkdownEditor` en Filament y preservación segura en `SanitizesHtmlContent`).
- Taxonomía ampliada: jerarquía de categorías (`categories.parent_id` con `is_primary` y `position`), columna `type` en `posts`/`pages` y módulo completo de etiquetas polimórficas `Tag` (`tags`, `taggables`, `HasTags`, `TagResource` y endpoints `/api/v1/tags`).
- Gestión administrativa de tokens API: alcance `TokenAbility::ContentWrite` (`content:write`), middleware `EnsureUserIsActiveAdmin`, página `/admin/api-tokens` y comando `php artisan api:token:create`.
- **Contrato API de ingesta (`/api/v1/content/*`)**: endpoints `/collections`, `/media`, `/media/{file}`, `/media/{file}/replace`, `DELETE /media/{file}` con deduplicación SHA-256 opcional, listado paginado `GET /api/v1/content/{collection}` y CRUD por `{collection}/{slug}` (`POST` con `409`, `PUT`, `PATCH` por idioma, `GET`, `DELETE`), regla `ValidContentFile` sin N+1, `SocialImageResource`, portadas unificadas en Filament (`ImageCropField::makeFileRecord16x9()` + `SyncsCoverFileUpload` con preservación legacy), `FileResource` (`/admin/files`), `ETag`/`304 Not Modified` en `/file/*`, comando `files:prune-orphans`, unificación de `Section` a Markdown nativo, metadatos `og:image:type`/`width`/`height` en `SeoService` (incluido `StaticPageController`), `tags` y galería en vistas de detalle, y documentación copiable con `bodyParameters()` completos en Scribe (0 warnings).
- Configuración explícita de Laravel Pint en `pint.json`.
- Servicio **Mailpit** (`axllent/mailpit`) en `docker-compose.yml` para pruebas de correo local (SMTP `:1025`, UI `:8025`).
- Plantillas de producción en `docs/deploys/`: `supervisor-worker.conf` y `crontab.example`.
- Tests de arquitectura en `tests/Unit/ArchitectureTest.php` (`env()` fuera de `config/`, llamadas de depuración, herencia `BaseApiController`, caché segura y blindaje de Scribe).
- Documentos estándar del repositorio: `SECURITY.md`, `CHANGELOG.md` y `Makefile`.
- Skills especializadas para agentes en `.agents/skills/`: `external-api-integration`, `project-bootstrap` y `release-preflight`, junto con la actualización integral de `module-development`.
- Rediseño del panel de usuario (`/panel`): `WelcomeWidget` a ancho completo, `UserStatsWidget`, `RecentApiTokensWidget`, `LatestPostsWidget`, secciones en `EditProfile` con Zona de peligro (borrado lógico seguro) y cuota visual + ejemplo cURL en `ApiTokens`.
- Mejoras en el panel admin (`/admin`): página centralizada `SystemCommands` (`/admin/commands`), pestañas por grupo y 25 registros por página en `ListSettings`, previsualización HTML estilizada y aislada en `SentEmailResource`, tabla mejorada en `SectionResource` y cast defensivo `SafeRoleCast` en `User`.

### Cambiado
- **Blindaje de Scribe contra datos reales**: eliminados `ResponseCalls` y `databaseFirst`/`factoryCreate` de `config/scribe.php`, añadidas anotaciones `@response` sintéticas en todos los endpoints de `api/v1`, bloqueado `scribe:generate` en producción en `AppServiceProvider` y retirado de `docs/deploys/deploy.sh`.
- Actualizados `README.md` (con logo corporativo y tarjetas del stack), `AGENTS.md` y la documentación técnica de `docs/info/` y `docs/apis/`.

### Eliminado
- Subsistema de generación de manuales PDF (`docs/manual/`, `GenerateManualPdf`, `ManualPdfService` y dependencias `barryvdh/laravel-dompdf` y `league/commonmark` de `composer.json`).

---

## [1.0.0] - 2026-11-20

### Añadido
- Base completa sobre **PHP 8.5**, **Laravel 13**, **PostgreSQL 18+**, **Filament 5** (`/admin` y `/panel`), **Tailwind CSS 4** (con `@fontsource/figtree` autoalojada), **Alpine.js 3**, **Vite 8** y **pnpm 11**.
- Módulos completos bilingües (ES/EN): Usuarios, Posts, Páginas, Categorías, Slides, Secciones, Configuración y Emails Enviados (con poda automática `MassPrunable`).
- API REST `/api/v1` con envelope uniforme (`ApiResponse`), `TokenAbility` en Sanctum 4, rate limiting diferenciado y documentación Scribe `/docs`.
- SEO técnico completo (`SeoService`, `SitemapService` atómico, `LlmsTxtService`, `/robots.txt` dinámico), accesibilidad WCAG 2.2 AA y suite automatizada sobre PostgreSQL 18 (`148+` tests).

---

> Creado: 2026-11-21 · Última revisión: 2026-11-23
