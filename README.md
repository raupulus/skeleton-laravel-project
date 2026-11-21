<p align="center">
  <img src="public/images/logos/logo.svg" alt="Skeleton Laravel Project" width="680">
</p>

<h1 align="center">Skeleton Laravel Project</h1>

<p align="center">
  Plantilla base profesional para aplicaciones Laravel con arquitectura modular, robusta y lista para producción.
</p>

<p align="center">
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.5"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://www.postgresql.org/"><img src="https://img.shields.io/badge/PostgreSQL-18+-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL 18+"></a>
  <a href="https://filamentphp.com/"><img src="https://img.shields.io/badge/Filament-5.x-FDAE4B?style=for-the-badge&logo=laravel&logoColor=111827" alt="Filament 5"></a>
  <a href="https://tailwindcss.com/"><img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4"></a>
  <a href="https://alpinejs.dev/"><img src="https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=111827" alt="Alpine.js 3"></a>
  <a href="https://vuejs.org/"><img src="https://img.shields.io/badge/Vue-3.x-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue 3"></a>
  <a href="https://vite.dev/"><img src="https://img.shields.io/badge/Vite-8.x-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite 8"></a>
  <a href="https://pnpm.io/"><img src="https://img.shields.io/badge/pnpm-11.x-F69220?style=for-the-badge&logo=pnpm&logoColor=white" alt="pnpm 11"></a>
  <a href="https://laravel.com/docs/sanctum"><img src="https://img.shields.io/badge/Sanctum-4.x-0EA5E9?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Sanctum 4"></a>
  <a href="https://phpstan.org/"><img src="https://img.shields.io/badge/Larastan-3.x-2563EB?style=for-the-badge&logo=php&logoColor=white" alt="Larastan / PHPStan"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/Licencia-MIT-10B981?style=for-the-badge" alt="Licencia MIT"></a>
</p>

*Última actualización: 2026-11-21*

Incluye autenticación web y API REST estandarizada, paneles Filament (`/admin` y `/panel`), sistema de contenidos bilingüe ES/EN (posts, páginas, categorías, slides, secciones), configuraciones dinámicas, registro de auditoría de emails, SEO técnico automatizado (`sitemap.xml`, `robots.txt` dinámico, `llms.txt`), Docker Compose completo y suite de tests sobre PostgreSQL 18.

---

## Stack tecnológico

| Tecnología | Versión | Propósito en el proyecto |
|-----------|---------|--------------------------|
| **PHP** | 8.5 | Lenguaje base con tipado estricto, backed enums y readonly properties |
| **Laravel** | 13.x | Framework principal |
| **PostgreSQL** | 18+ | **Motor de base de datos obligatorio** (`DB_CONNECTION=pgsql`, incluidos tests) |
| **Filament** | 5.x | Panel de administración (`/admin`) y panel de usuario (`/panel`) con tema Vite |
| **Tailwind CSS** | 4.x | Estilos frontend utilitarios configurados con `@theme` y `@fontsource/figtree` autoalojada |
| **Alpine.js** | 3.x | Interactividad ligera, carrusel accesible, dropdowns y modales |
| **Vue 3** | 3.x | Preparado en el frontend para componentes enriquecidos |
| **Vite + pnpm** | 8.x / 11.x | Bundler de assets y gestor de paquetes frontend |
| **Laravel Sanctum** | 4.x | Autenticación API con Bearer tokens personales y alcances (`TokenAbility`) |
| **spatie/laravel-translatable** | 6.x | Traducciones directas en campos JSON de modelos Eloquent |
| **spatie/laravel-sitemap** | 8.x | Generación atómica del sitemap XML multi-idioma |
| **knuckleswtf/scribe** | 5.x | Documentación interactiva y OpenAPI de la API REST (`/docs`) |
| **intervention/image** | 4.x | Procesamiento en servidor de imágenes, WebP, miniaturas y borrado EXIF/GPS |
| **symfony/html-sanitizer** | 8.x | Saneamiento seguro de contenido HTML rico y bloques embebidos |
| **Larastan + Pint + PHPUnit** | 3.x / 1.x / 12–13 | Análisis estático, formateo PSR-12 y tests automatizados (`composer check`) |

---

## Requisitos previos

- **PHP 8.5** o superior con extensiones: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `curl`, `gd` / `imagick`, `fileinfo`, `xml`, `intl`, `zip`.
- **PostgreSQL 18** o superior instalado y corriendo localmente o mediante Docker.
- **Composer 2.7+**
- **Node.js 20.19+ / 22.12+** y **pnpm 11+** (`packageManager: pnpm@11.7.0`)

---

## Instalación en Desarrollo Local

### Opción 1: Inicio Rápido Automatizado

```bash
# 1. Clonar el repositorio
git clone https://gitlab.com/raupulus/skeleton-laravel-project.git
cd skeleton-laravel-project

# 2. Configurar entorno inicial
cp .env.example .env

# 3. Ajustar credenciales de PostgreSQL en .env:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=skeleton_laravel
# DB_USERNAME=postgres
# DB_PASSWORD=tu_password

# 4. Instalar dependencias, generar clave, migrar y enlazar storage
php artisan project:install

# 5. Poblar con contenido corporativo de muestra
php artisan project:dummy

# 6. Iniciar entorno de desarrollo concurrente (servidor, colas, logs, vite)
composer run dev
```

### Opción 2: Instalación Manual Paso a Paso

```bash
# 1. Variables de entorno
cp .env.example .env

# 2. Dependencias PHP y JS
composer install
pnpm install

# 3. Clave y Storage
php artisan key:generate
php artisan storage:link

# 4. Base de datos (PostgreSQL)
php artisan migrate

# 5. Cargar datos corporativos de prueba
php artisan project:dummy

# 6. Compilar assets frontend
pnpm run build
# o para desarrollo interactivo:
pnpm run dev
```

---

## Despliegue con Docker

El proyecto incluye configuración Docker Compose lista para desarrollo y pruebas de despliegue:

| Servicio | Imagen / Build | Puerto | Descripción |
|----------|----------------|--------|-------------|
| **app** | PHP 8.5-FPM (`Dockerfile`, target `dev`) | - | Aplicación Laravel |
| **nginx** | `nginx:alpine` | `8000` (`APP_PORT`) | Servidor web y reverse proxy |
| **db** | `postgres:18-alpine` | `5432` (`DB_EXTERNAL_PORT`) | Base de datos PostgreSQL 18 |
| **redis** | `redis:7-alpine` | `6379` (`REDIS_EXTERNAL_PORT`) | Caché y colas en segundo plano |
| **queue** | PHP 8.5-FPM (`queue:work`) | - | Worker de colas en segundo plano |
| **scheduler** | PHP 8.5-FPM (`schedule:work`) | - | Planificador de tareas programadas (`sitemap`, `llms`, poda) |
| **mailpit** | `axllent/mailpit:latest` | `1025` / `8025` | Servidor SMTP y visor web de correos para desarrollo local |

```bash
# 1. Iniciar los contenedores
cp .env.example .env
docker compose up -d

# 2. Ejecutar la instalación desatendida dentro del contenedor app
docker compose exec app php artisan project:install --force

# 3. Poblar datos corporativos
docker compose exec app php artisan project:dummy

# 4. Acceso web
# Aplicación:  http://localhost:8000
# Panel Admin: http://localhost:8000/admin
# Panel User:  http://localhost:8000/panel
# Mailpit UI:  http://localhost:8025
```

---

## Despliegue en Servidor de Producción

Consulte las configuraciones de servidor en [docs/deploys/](docs/deploys/) (`nginx.conf`, `apache.conf`, `supervisor-worker.conf`, `crontab.example`, `deploy.sh`).

### Guía de Despliegue Paso a Paso

```bash
# 1. Clonar el código en el directorio del servidor
git clone https://gitlab.com/raupulus/skeleton-laravel-project.git /var/www/mi-proyecto
cd /var/www/mi-proyecto

# 2. Preparar el entorno de producción
cp .env.example.production .env

# 3. Configurar en .env los valores reales:
# APP_ENV=production
# APP_DEBUG=false
# APP_URL=https://tudominio.com
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_DATABASE=nombre_bd_prod
# DB_USERNAME=usuario_bd_prod
# DB_PASSWORD=contrasena_fuerte
# RECAPTCHA_SITE_KEY=clave_publica_google
# RECAPTCHA_SECRET_KEY=clave_secreta_google

# 4. Instalar dependencias optimizadas
composer install --no-dev --optimize-autoloader
pnpm install --frozen-lockfile
pnpm run build

# 5. Clave de cifrado y Storage
php artisan key:generate --force
php artisan storage:link

# 6. Migraciones de base de datos
php artisan migrate --force

# 7. Caché y optimización de Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan optimize

# 8. Generar sitemap y llms.txt iniciales
php artisan sitemap:generate
php artisan llms:generate

# 9. Configurar permisos de almacenamiento
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Automatización con `deploy.sh`

Para despliegues continuos posteriores, puede utilizar el script incluido:

```bash
bash docs/deploys/deploy.sh
```

---

## Scripts de Calidad, Análisis y Tests (Composer y Makefile)

El archivo `composer.json` (respaldado por [pint.json](pint.json) y [phpstan.neon](phpstan.neon)) y el [Makefile](Makefile) proveen atajos estandarizados para validación de código y ejecución de la suite sobre PostgreSQL 18 (`skeleton_laravel_testing`):

```bash
# Formatear el código con Laravel Pint (PSR-12)
composer run pint       # o: make pint

# Comprobar formato sin modificar archivos
composer run pint:test  # o: make pint-test

# Ejecutar análisis estático con PHPStan / Larastan
composer run analyse    # o: make analyse

# Verificación completa (Pint + PHPStan + PHPUnit compacto sobre PostgreSQL 18)
composer run check      # o: make check

# Ver todos los atajos disponibles (local y Docker)
make help
```

---

## Catálogo de Comandos Artisan Propios

| Comando | Descripción |
|---------|-------------|
| `php artisan project:install {--force}` | Instalación paso a paso o desatendida del proyecto preservando `APP_KEY` existente |
| `php artisan project:clear {--force} {--key}` | Limpieza integral de cachés y colas, rotación segura opcional de `APP_KEY` (solo con `--key`) y recomposición de autoload |
| `php artisan project:dummy {--fresh}` | Inserción de datos corporativos de muestra en todos los módulos (bloqueado en producción) |
| `php artisan sitemap:generate` | Genera atómicamente `public/sitemap.xml` con alternates `hreflang` para todas las rutas públicas |
| `php artisan llms:generate {--path=}` | Genera atómicamente `public/llms.txt` según la especificación oficial de `llmstxt.org` |

Especificación detallada de cada comando y tareas programadas (`routes/console.php`) en [docs/info/commands.md](docs/info/commands.md).

---

## Seguridad y Formularios Públicos

- **Rate Limiting**: Todos los formularios públicos (`/contact`, `/login`, `/register`, `/forgot-password`, `/reset-password`) aplican `throttle:10,1`, y los endpoints de la API REST aplican límites diferenciados por grupo (`throttle:3,1` a `throttle:60,1`).
- **Google reCAPTCHA v3**: Integrado mediante `App\Rules\Recaptcha` y `<x-recaptcha-script>`. Si `RECAPTCHA_SITE_KEY` o `RECAPTCHA_SECRET_KEY` no están definidas en `.env`, la validación se omite automáticamente para facilitar desarrollo local y tests.
- **Cabeceras de seguridad y saneamiento**: `SecurityHeaders` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, `COOP`, `CORP`, `CSP-Report-Only` y `HSTS` en HTTPS producción), `EnsureUserIsActive` y saneamiento HTML servidor con `HtmlSanitizerService`.

---

## Paneles Filament

- **Panel Administrador (`/admin`)**:
  - Acceso restringido a usuarios activos (`is_active = true`) con rol `admin` o `superadmin`.
  - Gestión integral de usuarios, páginas, artículos de blog, categorías, carruseles de diapositivas, secciones dinámicas, configuraciones (con protección `PROTECTED_KEYS`) y auditoría de emails enviados (aislados en `<iframe sandbox="">`).
  - Acciones de mantenimiento integradas: regenerar sitemap, regenerar `llms.txt`, limpiar caché y visor/descarga segura de logs.
- **Panel de Usuario (`/panel`)**:
  - Acceso para cualquier usuario registrado con cuenta activa (`is_active = true`) y email verificado.
  - Gestión de perfil personal (con verificación de contraseña actual y revocación de tokens al cambiarla) y gestión de tokens personales de API Sanctum con alcances mínimos (`TokenAbility`).

---

## Documentación Técnica

Toda la documentación técnica del proyecto se mantiene viva y actualizada bajo `docs/`:

- **[Guía para Agentes y Arquitectura](AGENTS.md)**: Directrices obligatorias, estructura del repositorio y mapa completo de rutas.
- **[Índice de Módulos Técnicos](docs/info/README.md)**: Especificación detallada de modelos, servicios, controladores, API REST y paneles.
- **[Catálogo de Componentes UI](docs/info/COMPONENTS.md)**: Componentes Blade normalizados (`<x-primary-button>`, `<x-text-input>`, `<x-modal>`, `<x-content-blocks>`, etc.).
- **[Guía de Diseño Visual](docs/info/DESIGN.md)**: Tokens Tailwind CSS v4, tipografía Figtree autoalojada y layout accesible WCAG 2.2 AA.
- **[Comandos Artisan](docs/info/commands.md)**: Documentación exhaustiva de comandos propios y tareas programadas.
- **[Seguridad](SECURITY.md)** y **[Changelog](CHANGELOG.md)**: Política de reporte responsable e historial de versiones.

---

## Autor

**Raúl Caro Pastorino** (`@raupulus`)

Desarrollador Full Stack Senior con más de 15 años de experiencia creando soluciones tecnológicas robustas y escalables, especializado en arquitectura Backend (PHP / Laravel, Python), PostgreSQL, Inteligencia Artificial aplicada en producción, administración de sistemas GNU/Linux y proyectos Open Source / IoT.

- 🌐 **Web y Portfolio**: [https://raupulus.dev](https://raupulus.dev)
- 📄 **CV Online**: [https://curriculum.raupulus.dev](https://curriculum.raupulus.dev)
- ✉️ **Contacto**: [public@raupulus.dev](mailto:public@raupulus.dev)
- 🦊 **GitLab**: [gitlab.com/raupulus](https://gitlab.com/raupulus)
- 🐙 **GitHub**: [github.com/raupulus](https://github.com/raupulus)
- 💼 **LinkedIn**: [linkedin.com/in/raulcaropastorino](https://www.linkedin.com/in/raulcaropastorino/)
- 🔗 **Redes y Comunidad**: [raupulus.dev/social](https://raupulus.dev/social/)

---

## Licencia

Este proyecto es software de código abierto bajo la licencia [MIT](LICENSE).

---

> Creado: 2026-08-26 · Última revisión: 2026-11-21
