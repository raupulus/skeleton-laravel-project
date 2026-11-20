# Acciones Admin

*Última actualización: 2026-11-20*

Sección del panel admin con acciones de mantenimiento del sistema. Accesible solo para usuarios activos con rol `admin` o `superadmin` en el grupo de navegación **Acciones**.

## Archivos principales

- `app/Filament/Admin/Pages/RegenerateSitemap.php` — Regeneración del sitemap XML inyectando `SitemapService`
- `app/Filament/Admin/Pages/RegenerateLlmsTxt.php` — Regeneración de `public/llms.txt` inyectando `LlmsTxtService`
- `app/Filament/Admin/Pages/ClearCache.php` — Limpieza de caché de Laravel
- `app/Filament/Admin/Pages/ViewLogs.php` — Visor de archivos de log con modal nativo Filament (`<x-filament::modal>`)
- `app/Actions/ResolveLogFileAction.php` — Validación segura contra path traversal y formateo dinámico de tamaño (KB/MB)
- `app/Http/Controllers/Web/LogDownloadController.php` — Descarga segura de logs
- `app/Filament/Admin/Widgets/LogDownloadWidget.php` — Widget de descarga rápida en dashboard (`labeled-from="xl"`)

## Páginas disponibles

- **Regenerar Sitemap (`/admin/regenerate-sitemap`)**: Modal de confirmación, invocación directa de `App\Services\SitemapService::generate()` y notificación nativa.
- **Regenerar llms.txt (`/admin/regenerate-llms-txt`)**: Modal de confirmación, invocación directa de `App\Services\LlmsTxtService::generate()` y notificación nativa.
- **Limpiar Caché (`/admin/clear-cache`)**: Ejecuta `optimize:clear` y `cache:clear` sin rotar `APP_KEY` ni lanzar subprocesos desde peticiones web.
- **Ver Logs (`/admin/view-logs`)**: Listado adaptable (`md:hidden` tarjetas móviles + tabla desktop), visualización en modal Filament (`<= 500` líneas) y descarga segura vía `admin.logs.download`.

## Seguridad

- Acceso restringido por panel a usuarios activos (`is_active = true`) con rol `admin` o `superadmin`.
- `ResolveLogFileAction` aplica `realpath()` + validación contra base `storage/logs` para impedir path traversal.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-20
