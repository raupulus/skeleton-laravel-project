---
name: project-bootstrap
description: Guía paso a paso para inicializar y adaptar Skeleton Laravel Project al arrancar un nuevo proyecto derivado o de cliente (identidad de marca, PostgreSQL 18, limpieza de referencias del skeleton, configuración de módulos, Scribe, sitemap, llms.txt y verificación completa). Úsala al clonar o forkear esta plantilla para crear una aplicación nueva.
---

# Skill de Inicialización de Proyecto Derivado (Project Bootstrap)

*Última actualización: 2026-11-21*

Esta skill guía la adaptación ordenada de **Skeleton Laravel Project** cuando se clona o forkea para iniciar un nuevo proyecto real, evitando restos de la plantilla base, conflictos de base de datos o fugas de credenciales de demostración.

---

## Flujo Secuencial en 8 Pasos

### Paso 1: Identidad del Proyecto y Metadatos
1. Actualizar metadatos de paquetes:
   - `composer.json`: `name`, `description`, `keywords`, `homepage`, `authors` (respetando la regla de privacidad: nunca usar correos personales privados).
   - `package.json`: revisar dependencias y nombre si aplica.
2. Actualizar enlaces y marca en:
   - `README.md` (título, descripción, repositorio Git, guía de despliegue con el dominio real).
   - `AGENTS.md` (descripción del proyecto en §1 y fecha de revisión).
3. Sustituir identidad visual en `public/`:
   - `public/images/logos/logo.svg` y variantes en `public/images/logos/`.
   - `public/favicon.svg`, `public/favicon.ico` y `public/site.webmanifest`.
   - `public/images/redes-sociales/og-preview-1200x630.webp` (imagen Open Graph por defecto `1200×630`).
4. Ajustar paleta de marca si el cliente requiere otros colores en `resources/css/app.css` (`@theme`) y `app/Providers/Filament/{AdminPanelProvider,PanelUserProvider}.php`, actualizando `docs/info/DESIGN.md`.

### Paso 2: Entorno y Bases de Datos PostgreSQL 18
1. Crear `.env` a partir de `.env.example` definiendo `APP_NAME`, `APP_URL`, `APP_TIMEZONE` y credenciales de PostgreSQL 18 (`DB_CONNECTION=pgsql`).
2. Configurar una base de datos de pruebas dedicada (p. ej. `<nombre_proyecto>_testing`) en PostgreSQL 18 y actualizar `DB_DATABASE` en `phpunit.xml`.
3. Revisar `.env.example` y `.env.example.production` para que reflejen los nombres de BD, correo remitente (`MAIL_FROM_ADDRESS`) y variables del nuevo proyecto sin ningún secreto real.
4. Ejecutar la puesta en marcha inicial:
   ```bash
   php artisan project:install
   ```

### Paso 3: Datos Iniciales y Seguridad de Credenciales Demo
1. Revisar `database/seeders/SettingSeeder.php` (`site_title`, `site_description`, `contact_email`, redes sociales, SEO por defecto) y `PageSeeder.php` (textos legales de `privacy`, `cookies`, `terms`).
2. Revisar `database/seeders/UserSeeder.php` y `DummyDataSeeder.php`:
   - Confirmar que permanecen bloqueados cuando `app()->isProduction()` es `true`.
   - En producción, crear el primer `superadmin` con credenciales seguras mediante consola o seeder productivo dedicado, nunca con `admin@example.com` / `password`.
3. Si se requiere desarrollo con contenido de muestra:
   ```bash
   php artisan project:dummy --fresh
   ```

### Paso 4: Revisión de Módulos Base y Arquitectura
1. Determinar qué módulos del skeleton se conservan (`Post`, `Page`, `Category`, `Slide`, `Section`, `Setting`, `SentEmail`) y cuáles se extienden.
2. Si el proyecto requiere composición modular de bloques en `Page`/`Post`, seguir la especificación en `docs/info/content_builder.md`.
3. Para cada nuevo módulo de negocio, seguir obligatoriamente la skill `module-development`.
4. Para cada API externa del cliente, seguir obligatoriamente la skill `external-api-integration`.

### Paso 5: Enlaces Simbólicos y Configuración de Agentes
Verificar que se mantienen los enlaces simbólicos unificados:
```bash
ls -la CLAUDE.md .claude
# CLAUDE.md -> AGENTS.md
# .claude -> .agents
```

### Paso 6: Regeneración de Artefactos de Descubrimiento y API
Regenerar la documentación API con ejemplos sintéticos (Scribe mantiene desactivados `ResponseCalls` y `databaseFirst` para no leer nunca datos reales de BD) y actualizar `public/llms.txt` y `public/sitemap.xml`:
```bash
php artisan scribe:generate --force
DB_DATABASE=<bd_testing> php artisan migrate:fresh --seed --no-interaction
DB_DATABASE=<bd_testing> php artisan llms:generate
php artisan sitemap:generate
```

### Paso 7: Compilación Frontend y Quality Gate
```bash
pnpm install
pnpm run build
composer run check
composer audit
pnpm audit
```

### Paso 8: Cierre Inicial en Git
1. Comprobar que `git status --short` solo contiene los cambios previstos y que ningún secreto ni archivo de `.gitignore` entra en el índice.
2. Verificar barrido de privacidad (cero correos personales, cero rutas locales privadas).
3. Registrar commits atómicos en español en la rama `dev` antes de comenzar el desarrollo de funcionalidades.

---

#### Checklist obligatorio de cierre
- [ ] `composer.json`, `README.md`, `AGENTS.md` y assets de marca (`logo.svg`, `favicon.svg`, `og-preview-1200x630.webp`) adaptados al nuevo proyecto.
- [ ] PostgreSQL 18 configurado para desarrollo y para testing dedicado en `phpunit.xml`.
- [ ] `SettingSeeder` y textos legales (`privacy`, `cookies`, `terms`) actualizados para el proyecto.
- [ ] `public/llms.txt`, `public/sitemap.xml` y `.scribe/` regenerados sin restos de `Skeleton Laravel Project`.
- [ ] `pnpm run build`, `composer run check`, `composer audit` y `pnpm audit` en verde.
- [ ] `git status` limpio y barrido de privacidad sin hallazgos.

---

> Creado: 2026-11-21 · Última revisión: 2026-11-21
