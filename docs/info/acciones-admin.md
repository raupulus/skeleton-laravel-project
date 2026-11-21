# Acciones Admin

*Última actualización: 2026-11-21*

Sección del panel admin con acciones de mantenimiento del sistema. Accesible solo para usuarios activos con rol `admin` o `superadmin` en el grupo de navegación **Acciones**, estructurado en dos entradas limpias: **Comandos** y **Ver Logs**.

## Archivos principales

- `app/Filament/Admin/Pages/SystemCommands.php` — Página centralizada `/admin/commands` con tarjetas ejecutables para Limpiar Caché, Regenerar Sitemap y Regenerar `llms.txt`
- `app/Filament/Admin/Pages/ViewLogs.php` — Visor de archivos de log (`/admin/view-logs`) con modal nativo Filament (`<x-filament::modal>`)
- `app/Actions/ResolveLogFileAction.php` — Validación segura contra path traversal y formateo dinámico de tamaño (KB/MB)
- `app/Http/Controllers/Web/LogDownloadController.php` — Descarga segura de logs
- `app/Filament/Admin/Widgets/LogDownloadWidget.php` — Widget de descarga rápida en dashboard (`labeled-from="xl"`)

## Páginas disponibles

- **Comandos (`/admin/commands`)**: Grid de tarjetas descriptivas con modal de confirmación nativo y fecha de última generación:
  - **Limpiar Caché (`optimize:clear`)**: Ejecuta `optimize:clear` y `cache:clear` sin rotar `APP_KEY` ni lanzar subprocesos desde peticiones web.
  - **Regenerar Sitemap (`sitemap:generate`)**: Invocación directa de `App\Services\SitemapService::generate()`.
  - **Regenerar llms.txt (`llms:generate`)**: Invocación directa de `App\Services\LlmsTxtService::generate()`.
- **Ver Logs (`/admin/view-logs`)**: Listado adaptable (`md:hidden` tarjetas móviles + tabla desktop), visualización en modal Filament (`<= 500` líneas) y descarga segura vía `admin.logs.download`.

## Seguridad

- Acceso restringido por panel a usuarios activos (`is_active = true`) con rol `admin` o `superadmin`.
- `ResolveLogFileAction` aplica `realpath()` + validación contra base `storage/logs` para impedir path traversal.

---

> Creado: 2026-11-01 · Última revisión: 2026-11-21
