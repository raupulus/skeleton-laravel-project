<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder de posts de documentación del skeleton project en formato Markdown nativo.
 * Idempotente: usa firstOrCreate por slug, se puede ejecutar varias veces sin duplicar.
 */
class PostSeeder extends Seeder
{
    /**
     * Crea los posts de documentación del proyecto.
     */
    public function run(): void
    {
        $adminId = User::where('email', 'admin@example.com')->first()?->id;
        $categoriesBySlug = Category::pluck('id', 'slug')->all();
        $catIds = array_values($categoriesBySlug);

        $posts = [
            [
                'slug' => 'introduccion-skeleton-laravel-project',
                'title' => ['es' => 'Introducción al Skeleton Laravel Project', 'en' => 'Introduction to Skeleton Laravel Project'],
                'excerpt' => [
                    'es' => 'Todo lo que necesitas saber para entender qué es este skeleton, qué incluye y cómo sacarle partido desde el primer día.',
                    'en' => 'Everything you need to know to understand this skeleton, what it includes and how to get the most out of it from day one.',
                ],
                'content' => [
                    'es' => <<<'MD'
## ¿Qué es el Skeleton Laravel Project?

Es una plantilla base para proyectos Laravel que ya tiene implementadas todas las funcionalidades comunes: autenticación web y API, panel de administración, sistema de contenido, traducciones, SEO, Docker y más. El objetivo es que puedas empezar un nuevo proyecto sin dedicar semanas a configuración y boilerplate.

## ¿Qué incluye?

- **PHP 8.5 + Laravel 13**: El stack más moderno, con typed properties, enums backed y return types en todos los métodos.
- **Filament 5**: Dos paneles separados (`/admin` para superadmin/admin y `/panel` para usuarios registrados).
- **Autenticación completa**: Web con Laravel Breeze y API con Sanctum. Roles: `superadmin`, `admin`, `user`.
- **Sistema de contenido**: Posts, Pages, Categorías, Tags, Archivos, Slides y Sections en Markdown nativo.
- **API REST v1**: Endpoints públicos, autenticados y de ingesta de contenidos, documentados con Scribe.
- **SEO**: Meta tags, Open Graph, Twitter Cards, JSON-LD, sitemap XML y `hreflang`.
- **Docker**: Configuración lista para desarrollo y producción.
- **Tests**: Feature y Unit tests sobre PostgreSQL 18.

## Inicio rápido

```bash
cp .env.example .env
composer install && pnpm install
php artisan project:install
php artisan serve
pnpm run dev
```
MD,
                    'en' => <<<'MD'
## What is Skeleton Laravel Project?

It is a base template for Laravel projects that already has all common features implemented: web and API authentication, admin panel, content system, translations, SEO, Docker and more.

## Quick start

```bash
cp .env.example .env
php artisan project:install
```
MD,
                ],
                'seo_title' => ['es' => 'Introducción al Skeleton Laravel Project', 'en' => 'Introduction to Skeleton Laravel Project'],
                'seo_description' => ['es' => 'Guía de inicio al skeleton: qué incluye, estructura, credenciales y cómo arrancar el proyecto.', 'en' => 'Getting started guide: what it includes, structure, credentials and how to start the project.'],
                'status' => 'published', 'featured' => true, 'is_active' => true,
                'published_at' => now()->subDays(30),
                '_categories' => ['documentacion', 'desarrollo'],
            ],
            [
                'slug' => 'panel-administracion-filament',
                'title' => ['es' => 'Panel de administración con Filament 5', 'en' => 'Admin panel with Filament 5'],
                'excerpt' => [
                    'es' => 'Cómo está estructurado el panel admin, qué recursos incluye, cómo acceder y cómo extenderlo con nuevos recursos.',
                    'en' => 'How the admin panel is structured, what resources it includes, how to access it and how to extend it with new resources.',
                ],
                'content' => [
                    'es' => <<<'MD'
## Dos paneles separados

El proyecto incluye dos paneles Filament con acceso independiente:

- **Panel Admin (`/admin`)**: Solo para usuarios con rol `superadmin` o `admin` y `is_active = true`. Gestión completa del sistema.
- **Panel Usuario (`/panel`)**: Para cualquier usuario con `is_active = true`. Permite editar su perfil y gestionar sus tokens API.

## Cómo añadir un nuevo Resource

```bash
php artisan make:filament-resource NombreModelo --generate
```

El resource se crea en `app/Filament/Admin/Resources/`. Edita el Navigation Group en el método `getNavigationGroup()`.
MD,
                    'en' => <<<'MD'
## Two separate panels

- **Admin Panel (`/admin`)**: Only for `superadmin` and `admin` roles.
- **User Panel (`/panel`)**: Any active user. Profile and API token management.

## Add a new Resource

```bash
php artisan make:filament-resource ModelName --generate
```
MD,
                ],
                'seo_title' => ['es' => 'Panel de administración Filament 5 — Guía completa', 'en' => 'Filament 5 Admin Panel — Complete Guide'],
                'seo_description' => ['es' => 'Guía de uso del panel admin: recursos disponibles, acceso, grupos de navegación y cómo extenderlo.', 'en' => 'Admin panel usage guide: available resources, access, navigation groups and how to extend it.'],
                'status' => 'published', 'featured' => true, 'is_active' => true,
                'published_at' => now()->subDays(28),
                '_categories' => ['documentacion'],
            ],
            [
                'slug' => 'api-rest-sanctum-documentacion',
                'title' => ['es' => 'API REST con Laravel Sanctum', 'en' => 'REST API with Laravel Sanctum'],
                'excerpt' => [
                    'es' => 'Cómo usar la API REST del proyecto: endpoints disponibles, autenticación con tokens Sanctum y cómo generar la documentación con Scribe.',
                    'en' => 'How to use the project REST API: available endpoints, authentication with Sanctum tokens and how to generate documentation with Scribe.',
                ],
                'content' => [
                    'es' => <<<'MD'
## Estructura de la API

La API está versionada bajo el prefijo `/api/v1`. Todos los controladores están en `app/Http/Controllers/Api/V1/`.

## Flujo de autenticación

```bash
curl -X POST /api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

## Documentación con Scribe

```bash
php artisan scribe:generate --force
```

Disponible en `/docs`.
MD,
                    'en' => <<<'MD'
## API Structure

The API is versioned under `/api/v1`. All controllers are in `app/Http/Controllers/Api/V1/`.

## Documentation with Scribe

```bash
php artisan scribe:generate --force
```

Available at `/docs`.
MD,
                ],
                'seo_title' => ['es' => 'API REST con Sanctum — Endpoints y autenticación', 'en' => 'REST API with Sanctum — Endpoints and authentication'],
                'seo_description' => ['es' => 'Referencia completa de la API REST: endpoints públicos y autenticados, tokens Sanctum y documentación Scribe.', 'en' => 'Complete REST API reference: public and authenticated endpoints, Sanctum tokens and Scribe documentation.'],
                'status' => 'published', 'featured' => true, 'is_active' => true,
                'published_at' => now()->subDays(25),
                '_categories' => ['documentacion', 'desarrollo'],
            ],
            [
                'slug' => 'sistema-traducciones-spatie-translatable',
                'title' => ['es' => 'Sistema de traducciones con Spatie Translatable', 'en' => 'Translation system with Spatie Translatable'],
                'excerpt' => [
                    'es' => 'Cómo funcionan las traducciones en los modelos Eloquent, cómo cambiar el idioma en el frontend y cómo gestionar los ficheros de idioma.',
                    'en' => 'How translations work in Eloquent models, how to switch language in the frontend and how to manage language files.',
                ],
                'content' => [
                    'es' => "## Dos niveles de traducción\n\n1. **Archivos de idioma Laravel** (`lang/es/`, `lang/en/`): Para textos estáticos de la UI.\n2. **spatie/laravel-translatable**: Para contenido dinámico en modelos almacenado en columnas `jsonb`.\n\nEl usuario cambia el idioma visitando `/lang/es` o `/lang/en`.",
                    'en' => "## Two translation levels\n\n1. **Laravel language files**: Static UI texts.\n2. **spatie/laravel-translatable**: Dynamic model content stored as `jsonb`.",
                ],
                'seo_title' => ['es' => 'Traducciones ES/EN con Spatie Translatable', 'en' => 'ES/EN Translations with Spatie Translatable'],
                'seo_description' => ['es' => 'Guía completa del sistema de traducciones: archivos de idioma, modelos traducibles y cambio de idioma.', 'en' => 'Complete translation system guide: language files, translatable models and language switching.'],
                'status' => 'published', 'featured' => false, 'is_active' => true,
                'published_at' => now()->subDays(22),
                '_categories' => ['documentacion'],
            ],
            [
                'slug' => 'despliegue-docker-laravel',
                'title' => ['es' => 'Despliegue con Docker', 'en' => 'Docker deployment'],
                'excerpt' => [
                    'es' => 'Cómo levantar el proyecto con Docker en desarrollo y prepararlo para producción usando docker-compose.',
                    'en' => 'How to run the project with Docker in development and prepare it for production using docker-compose.',
                ],
                'content' => [
                    'es' => "## Servicios incluidos\n\n- **app**: PHP 8.5 FPM\n- **nginx**: Servidor web\n- **db**: PostgreSQL 18 con volumen persistente\n\n```bash\ndocker compose up -d\ndocker compose exec app php artisan project:install --force\n```",
                    'en' => "## Services\n\n- **app**: PHP 8.5 FPM\n- **nginx**: Web server\n- **db**: PostgreSQL 18 with persistent volume",
                ],
                'seo_title' => ['es' => 'Despliegue con Docker — Guía paso a paso', 'en' => 'Docker Deployment — Step by step guide'],
                'seo_description' => ['es' => 'Cómo dockerizar el proyecto Laravel: servicios, variables de entorno, storage persistente y comandos útiles.', 'en' => 'How to dockerize the Laravel project: services, environment variables, persistent storage and useful commands.'],
                'status' => 'published', 'featured' => true, 'is_active' => true,
                'published_at' => now()->subDays(20),
                '_categories' => ['despliegue'],
            ],
            [
                'slug' => 'despliegue-produccion-nginx',
                'title' => ['es' => 'Despliegue en producción con Nginx', 'en' => 'Production deployment with Nginx'],
                'excerpt' => [
                    'es' => 'Guía para desplegar en un VPS con Nginx, configurar SSL, optimizar Laravel para producción y automatizar el deploy.',
                    'en' => 'Guide to deploy on a VPS with Nginx, configure SSL, optimize Laravel for production and automate deployment.',
                ],
                'content' => [
                    'es' => "## Proceso de despliegue\n\n```bash\nbash docs/deploys/deploy.sh\n```\n\nIncluye instalación de dependencias sin dev, compilación de assets, migraciones y optimización de caché.",
                    'en' => "## Deployment\n\n```bash\nbash docs/deploys/deploy.sh\n```",
                ],
                'seo_title' => ['es' => 'Despliegue en producción con Nginx y PHP 8.5', 'en' => 'Production deployment with Nginx and PHP 8.5'],
                'seo_description' => ['es' => 'Guía completa para desplegar en producción: Nginx, variables de entorno, optimización Laravel y scripts de deploy.', 'en' => 'Complete production deployment guide: Nginx, environment variables, Laravel optimization and deploy scripts.'],
                'status' => 'published', 'featured' => true, 'is_active' => true,
                'published_at' => now()->subDays(18),
                '_categories' => ['despliegue'],
            ],
            [
                'slug' => 'settings-dinamicos-helper-global',
                'title' => ['es' => 'Settings dinámicos y helper global setting()', 'en' => 'Dynamic settings and global helper setting()'],
                'excerpt' => [
                    'es' => 'Cómo usar el sistema de configuración dinámica: el helper setting(), la caché automática y cómo añadir nuevas keys desde Filament.',
                    'en' => 'How to use the dynamic configuration system: the setting() helper, automatic caching and how to add new keys from Filament.',
                ],
                'content' => [
                    'es' => "## ¿Qué son los Settings?\n\nSon pares clave-valor en la tabla `settings` cacheados por `SettingService`.\n\n```php\n\$title = setting('site_title', 'Mi Sitio Web');\n```",
                    'en' => "## What are Settings?\n\nKey-value pairs in the `settings` table cached by `SettingService`.",
                ],
                'seo_title' => ['es' => 'Sistema de settings dinámicos y helper setting()', 'en' => 'Dynamic settings system and setting() helper'],
                'seo_description' => ['es' => 'Guía del sistema de settings: helper global, caché, keys disponibles y cómo añadir nuevas configuraciones.', 'en' => 'Settings system guide: global helper, caching, available keys and how to add new configurations.'],
                'status' => 'published', 'featured' => false, 'is_active' => true,
                'published_at' => now()->subDays(16),
                '_categories' => ['documentacion'],
            ],
            [
                'slug' => 'comandos-artisan-personalizados',
                'title' => ['es' => 'Comandos Artisan personalizados del proyecto', 'en' => 'Custom Artisan commands'],
                'excerpt' => [
                    'es' => 'Los comandos artisan del proyecto: project:install, project:clear, sitemap:generate y llms:generate.',
                    'en' => 'The project artisan commands: project:install, project:clear, sitemap:generate and llms:generate.',
                ],
                'content' => [
                    'es' => "## Comandos disponibles\n\n- `php artisan project:install --force`: instalación guiada o desatendida.\n- `php artisan project:clear`: limpieza profunda de cachés.\n- `php artisan sitemap:generate`: generación atómica de `public/sitemap.xml`.\n- `php artisan llms:generate`: generación atómica de `public/llms.txt`.",
                    'en' => "## Available commands\n\n- `php artisan project:install --force`\n- `php artisan project:clear`\n- `php artisan sitemap:generate`\n- `php artisan llms:generate`",
                ],
                'seo_title' => ['es' => 'Comandos Artisan del proyecto: install, clear, sitemap', 'en' => 'Project Artisan commands: install, clear, sitemap'],
                'seo_description' => ['es' => 'Referencia de los comandos artisan del proyecto: qué hacen, cuándo usarlos y cómo programarlos.', 'en' => 'Project artisan commands reference: what they do, when to use them and how to schedule them.'],
                'status' => 'published', 'featured' => false, 'is_active' => true,
                'published_at' => now()->subDays(14),
                '_categories' => ['documentacion', 'desarrollo'],
            ],
            [
                'slug' => 'sistema-autenticacion-web-api',
                'title' => ['es' => 'Sistema de autenticación: Web y API', 'en' => 'Authentication system: Web and API'],
                'excerpt' => [
                    'es' => 'Cómo funciona la autenticación en el proyecto: Laravel Breeze para web, Sanctum para API, roles de usuario y políticas de acceso.',
                    'en' => 'How authentication works in the project: Laravel Breeze for web, Sanctum for API, user roles and access policies.',
                ],
                'content' => [
                    'es' => "## Autenticación Web y API\n\nWeb con Laravel Breeze (`routes/auth.php`) y API REST con Laravel Sanctum (`App\\Enums\\TokenAbility`).\n\nLos roles soportados son `superadmin`, `admin` y `user`.",
                    'en' => "## Web and API Authentication\n\nWeb with Laravel Breeze and REST API with Laravel Sanctum.",
                ],
                'seo_title' => ['es' => 'Autenticación web y API con Sanctum', 'en' => 'Web and API authentication with Sanctum'],
                'seo_description' => ['es' => 'Sistema de autenticación del proyecto: Breeze, Sanctum, roles PHP enum y políticas de acceso.', 'en' => 'Project authentication system: Breeze, Sanctum, PHP enum roles and access policies.'],
                'status' => 'published', 'featured' => false, 'is_active' => true,
                'published_at' => now()->subDays(12),
                '_categories' => ['documentacion', 'desarrollo'],
            ],
            [
                'slug' => 'vue3-alpinejs-frontend',
                'title' => ['es' => 'Vue 3 y Alpine.js en el frontend', 'en' => 'Vue 3 and Alpine.js in the frontend'],
                'excerpt' => [
                    'es' => 'Cómo añadir componentes Vue 3 al frontend Blade y cuándo usar Alpine.js para interactividad ligera.',
                    'en' => 'How to add Vue 3 components to the Blade frontend and when to use Alpine.js for light interactivity.',
                ],
                'content' => [
                    'es' => "## Interactividad en el frontend\n\n- **Alpine.js 3**: recomendado para dropdowns, modales y carruseles.\n- **Vue 3**: preparado en Vite para componentes interactivos complejos.",
                    'en' => "## Frontend interactivity\n\n- **Alpine.js 3**: light interactivity.\n- **Vue 3**: complex stateful components.",
                ],
                'seo_title' => ['es' => 'Vue 3 y Alpine.js en el frontend Laravel', 'en' => 'Vue 3 and Alpine.js in the Laravel frontend'],
                'seo_description' => ['es' => 'Cómo usar Vue 3 y Alpine.js en el proyecto: cuándo usar cada uno, añadir componentes y puntos de montaje.', 'en' => 'How to use Vue 3 and Alpine.js in the project: when to use each, adding components and mount points.'],
                'status' => 'published', 'featured' => false, 'is_active' => true,
                'published_at' => now()->subDays(10),
                '_categories' => ['desarrollo'],
            ],
        ];

        foreach ($posts as $data) {
            $categorySlugsList = $data['_categories'] ?? [];
            unset($data['_categories']);

            $post = Post::firstOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['user_id' => $adminId])
            );

            if (! empty($categorySlugsList)) {
                $cats = array_values(array_intersect_key($categoriesBySlug, array_flip($categorySlugsList)));
                if (! empty($cats)) {
                    $post->categories()->syncWithoutDetaching($cats);
                }
            } elseif (! empty($catIds)) {
                $post->categories()->syncWithoutDetaching([$catIds[0]]);
            }
        }
    }
}
