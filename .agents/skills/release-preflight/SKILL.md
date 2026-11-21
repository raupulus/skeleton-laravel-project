---
name: release-preflight
description: Checklist operativo previo a cerrar una fase, abrir Pull Request, hacer merge a main o desplegar a producción en Skeleton Laravel Project (Quality Gate completo sobre PostgreSQL 18, auditoría CVE, build CSS sin reglas dark huérfanas, regeneración limpia de Scribe/llms.txt, validación de documentación, seguridad de despliegue y barrido de privacidad). Úsala antes de cualquier release o merge a main.
---

# Skill de Validación Pre-Release y Despliegue (Release Preflight)

*Última actualización: 2026-11-21*

Esta skill estandariza las comprobaciones obligatorias antes de hacer merge a `main`, publicar una release o desplegar a producción en **Skeleton Laravel Project**, previniendo regresiones silenciosas del stack.

---

## Protocolo de Verificación en 7 Pasos

### Paso 1: Quality Gate de Código y Tests sobre PostgreSQL 18
Ejecutar la suite unificada (Pint PSR-12 + Larastan/PHPStan + PHPUnit sobre la BD PostgreSQL 18 de `phpunit.xml`):
```bash
composer run check
```
- **Criterio de paso**: Pint `passed`, PHPStan `[OK] No errors`, 100% de tests en verde con `0` fallos, `0` warnings y `0` tests omitidos o riesgosos.
- Confirmar inmediatamente después que ningún test dejó archivos rastreados modificados (`git status --short`).

### Paso 2: Auditoría de Vulnerabilidades (CVE)
```bash
composer audit
pnpm audit
```
- **Criterio de paso**: 0 vulnerabilidades conocidas (o plan documentado de mitigación si existiera un aviso sin parche upstream).

### Paso 3: Build Frontend y Depuración CSS Tailwind v4
```bash
pnpm run build
```
Comprobar que el CSS público compilado en `public/build/assets/app-*.css` no filtra clases `dark:` ni media queries `prefers-color-scheme: dark` procedentes de vistas ajenas al frontend público (`@import "tailwindcss" source(none)`):
```bash
grep -c "prefers-color-scheme: dark" public/build/assets/app-*.css || true
```
- **Criterio de paso**: compilación limpia de `app` y `filament/admin/theme.css`, y `0` reglas `prefers-color-scheme: dark` en `app-*.css`.

### Paso 4: Artefactos Generados (Scribe OpenAPI, `llms.txt` y `sitemap.xml`)
Confirmar que `config/scribe.php` mantiene desactivados `ResponseCalls`, `databaseFirst` y `factoryCreate` (verificado por `ArchitectureTest`) y que todos los endpoints API v1 usan `@response` sintéticos sin datos reales de BD ni de usuarios. Si cambiaron endpoints o rutas públicas, regenerar en local:
```bash
php artisan scribe:generate --force
DB_DATABASE=skeleton_laravel_testing php artisan migrate:fresh --seed --no-interaction
DB_DATABASE=skeleton_laravel_testing php artisan llms:generate
php artisan sitemap:generate
```
- Verificar que `.scribe/endpoints/*.yaml`, `resources/views/scribe/index.blade.php` y `storage/app/private/scribe/openapi.yaml` contienen **cero datos reales** de usuarios o BD local y no exponen campos internos (`user_id`, `deleted_at`, `password`).
- Confirmar que `docs/deploys/deploy.sh` **no** ejecuta `scribe:generate` en producción.

### Paso 5: Verificación de Documentación Viva y Enlaces
Validar que `README.md`, `AGENTS.md` y todos los archivos de `docs/info/` tengan cabecera `*Última actualización: YYYY-MM-DD*`, pie `> Creado: YYYY-MM-DD · Última revisión: YYYY-MM-DD` y **cero enlaces relativos rotos**:
```bash
php -r '
$files = array_merge(["README.md", "AGENTS.md"], glob("docs/info/*.md"), glob("docs/info/*/*.md"));
foreach ($files as $file) {
    $c = file_get_contents($file);
    if (!preg_match("/\*Última actualización: \d{4}-\d{2}-\d{2}\*/", $c)) exit("MISSING HEADER: $file\n");
    if (!preg_match("/> Creado: \d{4}-\d{2}-\d{2} · Última revisión: \d{4}-\d{2}-\d{2}/", $c)) exit("MISSING FOOTER: $file\n");
    if (preg_match_all("/!?\[[^\]]*\]\(([^)]+)\)/", $c, $m)) {
        foreach ($m[1] as $l) {
            if (preg_match("#^(https?://|mailto:|\#)#", $l)) continue;
            $clean = explode("#", $l)[0];
            if ($clean === "") continue;
            $target = dirname($file) === "." ? $clean : dirname($file) . "/" . $clean;
            if (!file_exists($target)) exit("BROKEN LINK in $file -> $l\n");
        }
    }
}
echo "ALL_DOCS_VALID (" . count($files) . " files)\n";
'
```

### Paso 6: Configuración de Producción y Barrido de Privacidad
1. Revisar `.env.example.production`, `Dockerfile`, `docker-compose.yml` y `docs/deploys/deploy.sh`:
   - `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`.
   - `config/cache.php` mantiene `'serializable_classes' => false` (y ningún `Cache::remember()` almacena objetos Eloquent).
   - `routes/console.php` conserva las tareas programadas con `->withoutOverlapping()`.
2. Ejecutar barrido de privacidad sobre el repositorio (excluyendo metadatos de terceros en lockfiles y assets vendor de Filament):
```bash
git grep -n -E '/[U]sers/|[g]mail\.com|@[h]otmail|@[y]ahoo' -- ':!composer.lock' ':!pnpm-lock.yaml' ':!public/js/filament' ':!public/css/filament' || echo "TRACKED_PRIVACY_CLEAN"
```
- **Criterio de paso**: `TRACKED_PRIVACY_CLEAN` (cero correos personales privados, cero rutas locales de usuario, cero credenciales reales).

### Paso 7: Higiene Git y Merge a `main`
1. Confirmar commits atómicos descriptivos en español y `git status --short` completamente vacío.
2. Si se realiza merge a `main`, volver a ejecutar `composer run check` si se generó commit de merge (o usar fast-forward limpio `git merge --ff-only dev`) y subir solo cuando el usuario lo solicite explícitamente.

---

#### Checklist obligatorio de cierre
- [ ] `composer run check` en verde (`pint --test`, `phpstan`, `phpunit` en PostgreSQL 18).
- [ ] `composer audit` y `pnpm audit` con 0 vulnerabilidades.
- [ ] `pnpm run build` limpio y `0` reglas `prefers-color-scheme: dark` en `app-*.css`.
- [ ] `public/llms.txt`, `sitemap.xml` y `.scribe/` sincronizados sin fugas de datos locales.
- [ ] `ALL_DOCS_VALID` en `README.md`, `AGENTS.md` y `docs/info/`.
- [ ] `TRACKED_PRIVACY_CLEAN` y `.env.example.production` / `deploy.sh` verificados.
- [ ] `git status --short` limpio antes del merge/push.

---

> Creado: 2026-11-21 · Última revisión: 2026-11-21
