# Módulo: Comandos Artisan

*Última actualización: 2026-11-23*

> Catálogo y especificación técnica exhaustiva de los comandos Artisan personalizados de la plataforma.

---

## Resumen

La plataforma incluye 7 comandos Artisan personalizados en `app/Console/Commands/` para automatizar la instalación inicial, la limpieza profunda y rotación segura de claves, la carga de datos corporativos de muestra, la generación del sitemap XML, la generación de `public/llms.txt`, la emisión segura de tokens API y la poda de archivos huérfanos.

| Comando | Firma | Archivo | Propósito |
|---------|-------|---------|-----------|
| **project:install** | `project:install {--force}` | `app/Console/Commands/ProjectInstall.php` | Instalación inicial guiada o desatendida preservando `APP_KEY` existente (bloqueado en producción sin confirmación) |
| **project:clear** | `project:clear {--force} {--key}` | `app/Console/Commands/ProjectClear.php` | Limpieza integral de cachés y colas (omite `queue:clear` en producción), rotación segura opcional solo con `--key` (preservando `APP_PREVIOUS_KEYS`) y autoload |
| **project:dummy** | `project:dummy {--fresh}` | `app/Console/Commands/ProjectDummy.php` | Población de datos corporativos de muestra en todos los módulos (bloqueado en producción) |
| **sitemap:generate** | `sitemap:generate` | `app/Console/Commands/GenerateSitemap.php` | Generación atómica de `public/sitemap.xml` con alternates `hreflang` para rutas públicas |
| **llms:generate** | `llms:generate {--path=}` | `app/Console/Commands/GenerateLlmsTxt.php` | Generación atómica de `public/llms.txt` (o `--path` alternativo para tests) según `llmstxt.org` |
| **api:token:create** | `api:token:create {email} {name} {--abilities=content:write} {--expires-days=}` | `app/Console/Commands/CreateApiTokenCommand.php` | Emisión desde consola de tokens Sanctum personales respetando estado activo, límites y alcances por rol |
| **files:prune-orphans** | `files:prune-orphans {--hours=24} {--dry-run}` | `app/Console/Commands/PruneOrphanFilesCommand.php` | Poda archivos sin vínculos en `fileables` tras superar la ventana de gracia configurada |

---

## 1. `php artisan project:install`

**Archivo**: `app/Console/Commands/ProjectInstall.php`

Automatiza la puesta en marcha inicial del proyecto en desarrollo o contenedores Docker. Puede ejecutarse de forma interactiva (preguntando cada paso) o desatendida con `--force`.

```bash
# Modo interactivo (pregunta antes de cada paso):
php artisan project:install

# Modo desatendido (ejecuta todos los pasos sin confirmación):
php artisan project:install --force
```

### Flujo de ejecución:
1. **Archivo `.env`**: Si no existe `.env`, copia `.env.example`.
2. **Dependencias PHP**: Ejecuta `composer install`.
3. **Dependencias JS**: Ejecuta `pnpm install`.
4. **Clave de aplicación**: Si `APP_KEY` está vacía, ejecuta `php artisan key:generate` (si ya existe una clave válida, la preserva sin sobrescribirla).
5. **Enlace de storage**: Si no existe `public/storage`, ejecuta `php artisan storage:link`.
6. **Migraciones**: Ejecuta `php artisan migrate` (con `--force` si se indicó).
7. **Imágenes de muestra**: Copia `public/images/default/slides/*` a `storage/app/public/slides/`.
8. **Seeders iniciales**: Ejecuta `php artisan db:seed`.
9. **Compilación de assets**: Ejecuta `pnpm run build`.

---

## 2. `php artisan project:clear`

**Archivo**: `app/Console/Commands/ProjectClear.php`

Realiza una limpieza profunda de la aplicación y recompone el mapa de clases de Composer. La rotación de `APP_KEY` **nunca se ejecuta con `--force` por sí solo**; requiere el flag explícito `--key` (y confirmación adicional si el entorno es `production`).

```bash
# Limpieza segura sin rotar APP_KEY:
php artisan project:clear --force

# Limpieza + rotación segura de APP_KEY preservando APP_PREVIOUS_KEYS:
php artisan project:clear --key
```

### Flujo de ejecución:
1. **Cachés de Laravel (`clearCaches`)**: Ejecuta `config:clear`, `route:clear`, `view:clear`, `event:clear`, `cache:clear` y `optimize:clear`.
2. **Colas (`clearQueues`)**: Ejecuta `queue:restart` (y `queue:clear --force` únicamente fuera de `production`).
3. **Rotación segura de `APP_KEY` (`regenerateKeySecurely`)** *(solo con `--key`)*:
   - Lee el archivo de entorno mediante `$this->laravel->environmentFilePath()`.
   - Antepone la clave previa a `APP_PREVIOUS_KEYS` antes de escribir la nueva clave `base64:...`.
4. **Autoload de Composer (`recomposeAutoload`)**: Ejecuta `composer dump-autoload` mediante `Symfony\Component\Process\Process`.

> **Nota**: La tarjeta **Limpiar Caché** dentro de **Comandos** del panel Filament (`/admin/commands`) no invoca `project:clear`; ejecuta únicamente `optimize:clear` y `cache:clear` para no rotar la clave ni lanzar procesos de consola desde peticiones web.

---

## 3. `php artisan project:dummy`

**Archivo**: `app/Console/Commands/ProjectDummy.php`  
**Seeder asociado**: `Database\Seeders\DummyDataSeeder`

Puebla todos los módulos de la plataforma con datos corporativos realistas bilingües (ES/EN) para desarrollo, pruebas y demostraciones con clientes.

```bash
# Inserción idempotente de datos sobre la BD actual:
php artisan project:dummy

# Reinicio completo de base de datos (migrate:fresh) antes de insertar datos:
php artisan project:dummy --fresh
```

### Módulos poblados:
1. **Usuarios (`UserSeeder`)**: `admin@example.com` (`superadmin`), `editor@example.com` (`admin`) y 10 usuarios con rol `user`.
2. **Configuraciones (`SettingSeeder`)**: 13 settings globales en los grupos `general`, `contact`, `social` y `seo` (incl. `site_description_en`).
3. **Categorías (`CategorySeeder`)**: 5 categorías traducibles (ES/EN).
4. **Páginas (`PageSeeder`)**: Páginas traducibles (incluyendo slugs canónicos `privacy`, `cookies`, `terms`).
5. **Blog (`PostSeeder`)**: Artículos con extractos, categorías, imágenes y traducciones ES/EN.
6. **Carruseles (`SlideSeeder`)**: 10 slides en zonas `home`, `about` y `services`.
7. **Secciones (`SectionSeeder`)**: 7 bloques dinámicos en zonas `home`, `about` y `contact`.
8. **Emails Enviados (`SentEmail`)**: Registros de auditoría de muestra (`sent` y `failed`).
9. **Assets**: Crea el enlace `storage:link` si falta y copia imágenes de muestra a `storage/app/public/{slides,posts,pages,categories,sections}`.

> ⚠️ **Guarda de seguridad**: Si `app()->isProduction()` es `true`, el comando aborta inmediatamente con código de error.

---

## 4. `php artisan sitemap:generate`

**Archivo**: `app/Console/Commands/GenerateSitemap.php`  
**Servicio**: `App\Services\SitemapService`

Genera dinámicamente `public/sitemap.xml` (ignorado en Git) con todas las rutas públicas e idiomas configurados en `config('locales.available')`.

```bash
php artisan sitemap:generate
```

### Programación periódica (`routes/console.php`):
```php
Schedule::command('sitemap:generate')->dailyAt('03:00')->withoutOverlapping();
Schedule::command('llms:generate')->dailyAt('03:15')->withoutOverlapping();
Schedule::command('model:prune')->dailyAt('03:30')->withoutOverlapping();
Schedule::command('sanctum:prune-expired', ['--hours=24'])->dailyAt('04:00')->withoutOverlapping();
Schedule::command('files:prune-orphans', ['--hours=24'])->dailyAt('04:15')->withoutOverlapping();
```

---

## 5. `php artisan llms:generate`

**Archivo**: `app/Console/Commands/GenerateLlmsTxt.php`  
**Servicio**: `App\Services\LlmsTxtService`

Genera atómicamente `public/llms.txt` siguiendo la especificación oficial de `llmstxt.org`, incluyendo el nombre y descripción del sitio, páginas principales, páginas dinámicas publicadas, los artículos más recientes del blog, documentación técnica (`/docs`, `/sitemap.xml`) y enlaces legales bajo `## Optional`.

```bash
php artisan llms:generate
```

---

## 6. `php artisan api:token:create`

**Archivo**: `app/Console/Commands/CreateApiTokenCommand.php`  
**Acción atómica**: `App\Actions\CreateUserTokenAction`

Emite un token personal Laravel Sanctum desde línea de comandos para automatizaciones, integraciones CI/CD o el sincronizador de ingesta `/api/v1/content/*`. Muestra el texto plano del token una única vez en consola.

```bash
# Token administrativo de ingesta de contenidos:
php artisan api:token:create admin@example.com "Sync Hub" --abilities=content:write

# Token de solo lectura con caducidad de 90 días:
php artisan api:token:create user@example.com "Reader App" --abilities=content:read,profile:read --expires-days=90
```

### Validaciones aplicadas:
1. Verifica que el usuario existe, tiene `is_active = true` y no está eliminado (`! isDeleted()`).
2. Comprueba los alcances solicitados frente a `TokenAbility::allowedPersonalValuesFor($user)`: `content:write` únicamente es válido para usuarios con rol `admin` o `superadmin` activos.
3. Valida `--expires-days` (`>= 1` si se indica) y delega en `CreateUserTokenAction` respetando el máximo de 20 tokens activos por usuario con bloqueo atómico.

---

## 7. `php artisan files:prune-orphans`

**Archivo**: `app/Console/Commands/PruneOrphanFilesCommand.php`

Limpia de forma segura los registros de `files` (junto con sus miniaturas y ficheros físicos en disco tras `DB::afterCommit()`) que carecen de filas en `fileables` y superan el umbral de horas configurado (por defecto 24h), útil tras cargas fallidas o abandonadas en el Paso 1 de `/api/v1/content/media`.

```bash
php artisan files:prune-orphans --hours=24 --dry-run
php artisan files:prune-orphans --hours=24
```

---

> Creado: 2026-11-01 · Última revisión: 2026-11-23
