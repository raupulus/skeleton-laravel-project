# AGENTS.md — Guía completa del proyecto para agentes de IA

*Última actualización: 2026-11-23*

Este archivo proporciona el contexto y las directrices obligatorias del proyecto para que los agentes de IA
puedan trabajar de forma autónoma, consistente y precisa. Léelo completamente antes de realizar cualquier modificación.

---

## 1. Descripción del proyecto

**Skeleton Laravel Project** es una plantilla base para aplicaciones Laravel con arquitectura modular, robusta y lista para producción. Incluye autenticación web y API, panel de administración Filament, sistema de contenidos (posts, páginas, slides, secciones), configuraciones dinámicas, registro de auditoría de emails, internacionalización (ES/EN), SEO automatizado, Docker y tests automatizados.

---

## 2. Stack tecnológico

- **PHP 8.5** — Tipado estricto en parámetros y retornos, backed enums, readonly properties, typed properties.
- **Laravel 13** — Framework principal.
- **Base de datos — PostgreSQL 18+** — **OBLIGATORIO**: La base de datos que se usará es SIEMPRE PostgreSQL 18 o superior (`DB_CONNECTION=pgsql`), incluida la suite automatizada de tests (`DB_DATABASE=skeleton_laravel_testing` en `phpunit.xml`). No utilizar MySQL ni SQLite.
- **Filament 5** — Panel admin (`/admin`) y panel de usuario (`/panel`) con tema compilado Vite (`resources/css/filament/admin/theme.css`). Completamente traducido al español.
- **Tailwind CSS 4** — Motor de estilos CSS utilitarios configurado con `@theme` y fuente `@fontsource/figtree` autoalojada en `resources/css/app.css`.
- **Alpine.js 3** — Interactividad reactiva ligera, carrusel y modales.
- **Vue 3** — Preparado en el frontend para componentes enriquecidos (no requerido en producción aún).
- **pnpm 11 + Vite 8** — Gestor de paquetes frontend (`packageManager: pnpm@11.7.0`) y bundler de assets (`pnpm install`, `pnpm run build`).
- **Laravel Sanctum 4** — Autenticación API mediante Bearer tokens personales y alcances (`TokenAbility`).
- **spatie/laravel-translatable 6** — Gestión de traducciones en campos JSON de modelos Eloquent.
- **spatie/laravel-sitemap 8** — Generación atómica automatizada de sitemaps XML.
- **knuckleswtf/scribe 5** — Documentación interactiva y OpenAPI de la API REST accesible en `/docs`.
- **intervention/image 4 & symfony/html-sanitizer 8** — Procesamiento seguro de imágenes en servidor (WebP, miniaturas, borrado EXIF/GPS) y saneamiento HTML.
- **Larastan 3 & Laravel Pint** — Análisis estático PHPStan (`composer run analyse`) y formateo PSR-12 (`composer run check`).

---

## 3. Control de versiones y Exclusiones Git (`.gitignore`)

Los siguientes directorios y archivos están estrictamente excluidos del repositorio git y **NUNCA** deben añadirse al control de versiones:
- `node_modules/`, `vendor/`, `template/` (y `/template`).
- Entornos y secretos: `.env`, `.env.backup`, `.env.production` (solo se versionan `.env.example` y `.env.example.production`, sin contraseñas ni datos privados).
- Carpetas internas y de agentes: `.junie/`, `/skills/`, `docs/planning/`, `pnpm-store/`, `docs/auditorias/`, `.docker/`.
- IDEs y editores: `.idea/`, `.vscode/`, `*.sublime-*`, `.DS_Store`, `Thumbs.db`.
- Logs y cachés: `/storage/logs/*.log`, `bootstrap/cache/*.php`, `storage/framework/cache/`.
- Artefactos generados: `public/build/`, `public/sitemap.xml`, `public/docs/api/`, `.scribe/endpoints.cache/`, `storage/app/private/scribe/`.

### ⚠️ Política de commits — OBLIGATORIO
- **Commits atómicos o agrupados por funcionalidad**: cada commit debe agrupar únicamente cambios relacionados que compartan un mismo contexto (una funcionalidad, un fix, una refactorización, una actualización de dependencias, la documentación de un módulo...). Se cierra el commit de un contexto **antes** de pasar al siguiente.
- **Nada de commits inútiles**: no crear commits triviales o fragmentados sin contexto propio (p. ej. "fix typo" seguido de "fix typo 2", o un commit por archivo), ni commits "cajón de sastre" que mezclen funcionalidades distintas.
- **Separar estilo de lógica**: los cambios masivos de formato (Pint) van en un commit propio, sin mezclarse con cambios funcionales.
- **Cada commit debe dejar el proyecto estable**: los tests (`composer check`) deben pasar tras cada commit.
- **Mensaje descriptivo en español**: primera línea breve en imperativo/presente que resuma el contexto (≤ 72 caracteres) y, si aporta valor, un cuerpo con viñetas explicando el qué y el porqué.
- **Código, tests y documentación juntos**: si un cambio funcional requiere actualizar tests o `docs/info/`, se incluyen en el mismo commit de esa funcionalidad.

### Enlaces simbólicos de configuración unificada
- El directorio `.claude` debe ser un enlace simbólico apuntando a `.agents`:
  ```bash
  ln -s .agents .claude
  ```
- El archivo `CLAUDE.md` debe ser un enlace simbólico directo apuntando a `AGENTS.md`:
  ```bash
  ln -s AGENTS.md CLAUDE.md
  ```

---

## 4. Roles y Permisos de la Plataforma

La plataforma implementa tres roles definidos mediante el enum respaldado `App\Enums\Role`:

| Rol | Valor (`role`) | Acceso Panel Admin (`/admin`) | Acceso Panel Usuario (`/panel`) | API REST | Propósito |
|-----|----------------|-------------------------------|---------------------------------|----------|-----------|
| **SuperAdmin** | `superadmin` | Sí (Total) | Sí | Sí | Acceso completo a todos los módulos y único rol autorizado para crear, editar, eliminar o restaurar cuentas `admin` y `superadmin` |
| **Admin** | `admin` | Sí (Total salvo cuentas admin) | Sí | Sí | Acceso completo 100% a todos los módulos y gestión de usuarios estándar (`user`); nunca puede editar/eliminar a otro `admin` o `superadmin` |
| **User** | `user` | No | Sí (si `is_active = true` y email verificado) | Sí | Usuario registrado general; gestiona su perfil y sus tokens de API |

> El método `canAccessPanel(Panel $panel)` en `App\Models\User` restringe el acceso al panel admin únicamente a usuarios con rol `superadmin` o `admin` y estado `is_active = true`, mientras que `/panel` permite el acceso a cualquier usuario activo (`is_active = true`).

---

## 5. Convenciones de Código y Estándares Obligatorios

### Idioma
- **Código (clases, métodos, propiedades, variables, rutas)**: Inglés estrictamente.
- **Comentarios y explicaciones**: Español.
- **Mensajes de validación y UI**: Español.
- **Comentarios de migraciones**: Español.

### Estilo y Calidad
- **PSR-12 estrictamente**: Formatear con Laravel Pint (`composer run pint`).
- **Tipado estricto**: Todas las funciones, métodos y propiedades deben contar con tipos nativos PHP (return types y parameter types sin excepción). Nunca usar `var`, siempre `string`, `int`, `bool`, `array`, `void`, etc.
- **Documentación PHPDoc**:
  - Todos los modelos Eloquent deben documentarse con `@property`, `@method` y relaciones en la cabecera de la clase.
  - Todos los métodos públicos deben contener DocBlocks completos con `@param` y `@return`.
  - Todas las migraciones deben estar comentadas explicando el propósito de tablas y columnas.
- **Tests automatizados obligatorios**: Toda funcionalidad o módulo nuevo implementado debe disponer de tests automatizados que la validen (`php artisan test --compact` o `composer check`).

### ⚠️ URLs y Rutas Dinámicas — OBLIGATORIO
**NUNCA escribir URLs hardcodeadas en vistas Blade ni controladores.**
- Usar siempre helpers de rutas nombradas: `route('home')`, `route('contact')`, `route('filament.admin.pages.dashboard')`.
- Las rutas de login y los paneles Filament deben ser totalmente dinámicas para poder desplegarse en cualquier dominio, subdominio o subdirectorio sin fallos de redirección.
- Las imágenes y assets subidos deben enlazarse dinámicamente:
  ```blade
  <img src="{{ $model->image_url }}" alt="{{ $model->title }}">
  {{-- o mediante el helper global --}}
  <img src="{{ media_url($model->image) }}" alt="{{ $model->title }}">
  ```
  O para archivos estáticos en `public/`:
  ```blade
  <img src="{{ asset('images/logo.png') }}" alt="Logo">
  ```

### ⚠️ Textos y Traducciones en Vistas Blade — OBLIGATORIO
**NUNCA escribir textos hardcodeados en vistas Blade.**
1. **Textos estáticos de interfaz**: Usar `__('messages.key')` o `__('Log in')` (vía `lang/es.json` y `lang/{es,en}/messages.php`).
2. **Contenido dinámico de modelos**: Usar `$model->getTranslation('campo', app()->getLocale())`.
3. El idioma por defecto es español (`es`), fallback en inglés (`en`). La zona horaria en `config/app.php` es `Europe/Madrid` (`env('APP_TIMEZONE', 'Europe/Madrid')`); el frontend muestra las fechas formateadas con `format_date($date, 'd/m/Y')` o según el idioma activo.

### ⚠️ Backend Filament — Traducciones y Formularios
1. **Traducción integral**: Todos los labels de formulario, columnas de tabla, badges, acciones y títulos (`getModelLabel()`, `getPluralModelLabel()`, `getNavigationGroup()`) deben usar `__('filament.key')` con correspondencia exacta en `lang/es/filament.php` y `lang/en/filament.php`.
2. **Subida de imágenes con editor**: Todo campo `FileUpload` en Filament se implementará con cropper/editor por defecto (`->imageEditor()`), preferentemente utilizando la clase helper `App\Filament\Components\ImageCropField`:
   - 16:9 (`make16x9()`): Imagen principal de posts, páginas, secciones, slides, categorías.
   - 8:12 (`make8x12()`): Imagen vertical de slides.
   - 4:3 (`make4x3()`): Avatares de usuario.
3. **Validación permisiva pero segura**: Gestionar los errores de validación mediante notificaciones nativas de Filament (`Notification::make()->danger()->send()`), sin generar bloques HTML crudos.

### ⚠️ Formularios Públicos, Rate Limiting y Google reCAPTCHA v3
- **Rate limiting activo**: Todos los formularios públicos de la web (contacto, login, registro, recuperación de contraseña, newsletter, etc.) deben incluir protección contra abuso mediante `throttle:10,1` en su ruta POST.
- **Protección Google reCAPTCHA v3**:
  - Implementada mediante la regla `App\Rules\Recaptcha`.
  - **Comprobación condicional**: Si las claves `RECAPTCHA_SITE_KEY` o `RECAPTCHA_SECRET_KEY` no están definidas en el `.env`, la validación se ignora automáticamente para permitir desarrollo local y tests sin bloqueos.
  - **Sin honeypots**: No crear campos honeypot a menos que se solicite explícitamente.
  - En la vista Blade, incluir el componente invisible `<x-recaptcha-script action="nombre_accion" />`.

### ⚠️ Documentación API (Scribe) — CERO Datos Reales — OBLIGATORIO
**NUNCA permitir que `php artisan scribe:generate` lea registros reales de la base de datos (ni en producción ni en local, donde pueden existir volcados reales).**
- En `config/scribe.php` **deben permanecer desactivados** `ResponseCalls` (`removeStrategies(Defaults::RESPONSES_STRATEGIES, [Strategies\Responses\ResponseCalls::class])`), `databaseFirst` y `factoryCreate` (`models_source => ['factoryMake']`, `database_connections_to_transact => []`).
- **Prohibido en producción**: `AppServiceProvider` bloquea `scribe:generate` cuando `app()->isProduction()` y `docs/deploys/deploy.sh` no debe invocarlo. La documentación se genera en local con ejemplos sintéticos y se sube ya preparada.
- **Ejemplos sintéticos obligatorios**: Todo endpoint nuevo o modificado en `app/Http/Controllers/Api/V1/` debe declarar sus respuestas de ejemplo mediante anotaciones `@response` con datos 100% ficticios (`@example.com`, slugs y textos de muestra).
- Esta regla está protegida automáticamente por `tests/Unit/ArchitectureTest.php`.

---

## 6. Catálogo de Componentes UI Reutilizables

Consulte la especificación completa en [COMPONENTS.md](docs/info/COMPONENTS.md).

> **DIRECTRIZ DE REUTILIZACIÓN**: Se prohíbe maquetar botones, inputs, modales, alertas o dropdowns con clases Tailwind manuales si ya existe un componente Blade equivalente en `resources/views/components/`:
> - Botones: `<x-primary-button>`, `<x-secondary-button>`, `<x-danger-button>`
> - Formulario: `<x-text-input>`, `<x-input-label>`, `<x-input-error>`, `<x-recaptcha-script>`
> - Mensajes: `<x-flash-messages>`, `<x-auth-session-status>`
> - Navegación: `<x-nav-link>`, `<x-responsive-nav-link>`, `<x-dropdown>`, `<x-dropdown-link>`, `<x-modal>`, `<x-language-switcher>`, `<x-breadcrumbs>`
> - Contenido y estructura: `<x-post-card>`, `<x-section-block>`, `<x-slide-carousel>`, `<x-pagination>`, `<x-content-blocks>`, `<x-static-page-layout>`, `<x-error-page>`, `<x-application-logo>`

---

## 7. Catálogo de Comandos Propios

Consulte la especificación detallada en [commands.md](docs/info/commands.md).

| Comando | Función Principal |
|---------|-------------------|
| `php artisan project:install {--force}` | Instalación guiada o desatendida del entorno, migraciones, seeders y assets preservando `APP_KEY` existente |
| `php artisan project:clear {--force} {--key}` | Limpieza profunda de cachés, reinicio de colas, rotación segura opcional de `APP_KEY` (solo con `--key`) y `composer dump-autoload` |
| `php artisan project:dummy {--fresh}` | Inserción de datos corporativos de muestra en todos los módulos (bloqueado en producción) |
| `php artisan sitemap:generate` | Generación atómica de `public/sitemap.xml` con alternates `hreflang` para todas las rutas públicas |
| `php artisan llms:generate {--path=}` | Generación atómica de `public/llms.txt` siguiendo la especificación oficial de `llmstxt.org` |
| `php artisan api:token:create` | Emisión segura desde CLI de tokens Sanctum personales (incl. `content:write` para administradores activos) |
| `php artisan files:prune-orphans {--hours=24} {--dry-run}` | Poda archivos sin vínculos en `fileables` tras superar la ventana de gracia |

---

## 8. Protocolo de Planificación con Checklists

Cuando se planifique una tarea, fase o módulo nuevo en el proyecto:
1. Toda fase o módulo debe comenzar con una **descripción clara del objetivo**.
2. Toda fase o módulo debe finalizar con un **checklist de verificación** (`- [ ] Tarea...`).
3. Un elemento del checklist **solo se marcará como verificado (`[x]`) cuando se haya comprobado y ejecutado en el sistema real** que la funcionalidad se cumple perfectamente.

Las dudas de implementación o planificación se registran en `docs/planning/dudas/` agrupadas, numeradas, con hueco para responder y control de estado (`[ ] Pendiente` | `[x] Resuelta` | `[ ] Ignorada`).

Las auditorías de código solicitadas se documentan en `docs/auditorias/` (directorio excluido en `.gitignore`).

---

## 9. ⚠️ Protocolo de Documentación Técnica Viva (`docs/info/`)

La documentación de cada módulo se encuentra en `docs/info/`. **Es obligatorio por protocolo mantenerla actualizada ante cualquier cambio en el código.**

### Reglas de Mantenimiento de Documentación:
1. **Fecha de actualización obligatoria**: **TODO** archivo de documentación dentro de `docs/` en cualquier subdirectorio debe llevar obligatoriamente la fecha de actualización (`*Última actualización: YYYY-MM-DD*`) para auditar su vigencia.
2. **Modificación de módulos**: Al modificar campos, relaciones, lógica o rutas de un módulo, actualizar su respectivo archivo `.md` en `docs/info/`.
3. **Nuevos módulos**: Crear su archivo `.md` en `docs/info/`, añadirlo al índice `docs/info/README.md` y a la tabla de `AGENTS.md`.
4. **Diseño visual**: Todo lo referente a tokens Tailwind CSS v4, layout y paleta se documenta en `docs/info/DESIGN.md`.
5. **Componentes UI**: Se documentan exhaustivamente en `docs/info/COMPONENTS.md`.
6. **APIs**:
   - Cómo nuestra app consume o integra APIs de terceros se documenta en `docs/info/apis/`.
   - La documentación oficial externa del proveedor se sitúa en `docs/apis/` como referencia.
   - Cada archivo en `docs/info/apis/` debe enlazar a la documentación oficial en `docs/apis/`.
7. **Plantilla oficial**: Para documentar cualquier nuevo módulo, usar como base la plantilla obligatoria `docs/info/_MODULE_TEMPLATE.md`.
8. **Mantenimiento obligatorio de `public/llms.txt`**: Cada vez que se añadan, modifiquen o eliminen rutas web públicas, módulos de contenido público, endpoints públicos de la API o la descripción general del proyecto, **es obligatorio** actualizar `App\Services\LlmsTxtService` (si aplica) y ejecutar `php artisan llms:generate` para mantener `public/llms.txt` válido según `llmstxt.org` y sincronizado con la aplicación.

> 💡 **Directriz de Lectura Dirigida y Economía de Tokens**: Al trabajar en un módulo o funcionalidad específica (ej. noticias, páginas, usuarios), el agente debe consultar **únicamente** el archivo técnico correspondiente en `docs/info/[modulo].md` y la guía de diseño en `docs/info/DESIGN.md` en caso de tocar el frontend/vistas. No debe leer el resto de archivos de `docs/info/` a menos que sea estrictamente necesario para resolver una relación cruzada entre modelos.

### Tabla Índice de Documentación Técnica (`docs/info/`)

| Archivo | Módulo |
|---------|--------|
| [_MODULE_TEMPLATE.md](docs/info/_MODULE_TEMPLATE.md) | Plantilla oficial obligatoria de 7 puntos para documentar nuevos módulos |
| [content_builder.md](docs/info/content_builder.md) | Especificación técnica del constructor modular de bloques (Page / Post Builder) |
| [COMPONENTS.md](docs/info/COMPONENTS.md) | Catálogo de componentes Blade UI reutilizables y directrices |
| [DESIGN.md](docs/info/DESIGN.md) | Especificación de diseño, esquema Tailwind CSS v4 y layout |
| [commands.md](docs/info/commands.md) | Especificación completa de comandos Artisan personalizados |
| [apis/README.md](docs/info/apis/README.md) | Arquitectura y consumo de APIs externas en la aplicación |
| [apis/recaptcha.md](docs/info/apis/recaptcha.md) | Integración servidor a servidor de Google reCAPTCHA v3 |
| [usuarios.md](docs/info/usuarios.md) | Gestión de usuarios, roles y autenticación |
| [posts.md](docs/info/posts.md) | Sistema de blog con artículos traducibles |
| [paginas.md](docs/info/paginas.md) | Páginas de contenido estático/dinámico |
| [categorias.md](docs/info/categorias.md) | Taxonomía jerárquica compartida entre posts y páginas |
| [tags.md](docs/info/tags.md) | Etiquetas transversales polimórficas (`tags` y `taggables`) |
| [files.md](docs/info/files.md) | Módulo polimórfico `files`, `file_thumbnails`, WebP y rutas `/file/*` |
| [slides.md](docs/info/slides.md) | Carruseles de imágenes agrupados por zona |
| [secciones.md](docs/info/secciones.md) | Bloques de contenido dinámico del frontend |
| [configuracion.md](docs/info/configuracion.md) | Ajustes globales del sistema (key-value) |
| [emails-enviados.md](docs/info/emails-enviados.md) | Registro de auditoría de emails |
| [servicio-email.md](docs/info/servicio-email.md) | EmailService — envío centralizado de emails |
| [servicio-seo.md](docs/info/servicio-seo.md) | SeoService — gestión dinámica de meta tags SEO |
| [servicio-settings.md](docs/info/servicio-settings.md) | SettingService — acceso cacheado a configuración |
| [servicio-sitemap.md](docs/info/servicio-sitemap.md) | SitemapService — generación del sitemap XML |
| [autenticacion.md](docs/info/autenticacion.md) | Auth web (Breeze), API (Sanctum), policies, guards |
| [traducciones.md](docs/info/traducciones.md) | Sistema i18n: archivos de idioma, modelos traducibles |
| [panel-admin.md](docs/info/panel-admin.md) | Panel de administración Filament |
| [panel-usuario.md](docs/info/panel-usuario.md) | Panel de usuario con perfil y tokens API |
| [api-rest.md](docs/info/api-rest.md) | Endpoints públicos y autenticados de la API v1 |
| [content-ingestion-api.md](docs/info/content-ingestion-api.md) | Contrato extensible `/api/v1/content/*` para ingesta de contenidos Markdown y media |
| [frontend.md](docs/info/frontend.md) | Vistas Blade, layout, componentes y páginas |
| [traits.md](docs/info/traits.md) | HasSlug, HasStatus, HasSeo, HasFiles, HasTags, HasGenericImages, BelongsToUser, CleansUpStorageFiles, InvalidatesAdminDashboardCache, SanitizesHtmlContent |
| [enums.md](docs/info/enums.md) | Role, ContentStatus, EmailStatus, SettingType, TokenAbility |
| [acciones-admin.md](docs/info/acciones-admin.md) | Acciones del panel admin (Sitemap, llms.txt, Caché, Logs) |


---

## 10. Estructura Completa de Directorios del Proyecto

> ⚠️ **Nota para agentes**: Esta estructura debe mantenerse actualizada si se añaden o eliminan directorios relevantes.

```
skeleton-laravel-project/
├── .agents/                      # Configuración centralizada de agentes y automatizaciones
├── .claude -> .agents            # Enlace simbólico a .agents
├── CLAUDE.md -> AGENTS.md        # Enlace simbólico a AGENTS.md
├── AGENTS.md                     # Directrices maestras del proyecto
├── CHANGELOG.md                  # Historial de cambios (Keep a Changelog)
├── Makefile                      # Atajos de desarrollo local, Docker y Quality Gate
├── README.md                     # Documentación de instalación y despliegue
├── SECURITY.md                   # Política de divulgación responsable de vulnerabilidades
├── pint.json                     # Configuración explícita de Laravel Pint (PSR-12)
├── app/
│   ├── Actions/                  # CreateUserTokenAction, ResolveLogFileAction
│   ├── Casts/                    # SafeRoleCast (fallback seguro a Role::User)
│   ├── Console/Commands/         # ProjectInstall, ProjectClear, ProjectDummy, GenerateSitemap, GenerateLlmsTxt, CreateApiTokenCommand, PruneOrphanFilesCommand
│   ├── Contracts/                # ContentCollectionHandler
│   ├── DTOs/                     # ContentEntryData
│   ├── Enums/                    # Role, ContentStatus, EmailStatus, SettingType, TokenAbility
│   ├── Filament/
│   │   ├── Admin/                # Panel Admin (/admin): Resources, Pages, Widgets
│   │   │   ├── Pages/            # SystemCommands (/admin/commands), ViewLogs (/admin/view-logs), ApiTokens (/admin/api-tokens)
│   │   │   ├── Resources/        # User, Post, Page, Category, Tag, Slide, File, Section, Setting, SentEmail
│   │   │   └── Widgets/          # StatsOverviewWidget, PostsChartWidget, LatestEmailsWidget, LogDownloadWidget
│   │   ├── Auth/                 # Login personalizado Filament (con normalización de email y reCAPTCHA)
│   │   ├── Components/           # ImageCropField, ContentFormComponents
│   │   ├── Concerns/             # SyncsCoverFileUpload
│   │   └── Panel/                # Panel Usuario (/panel): EditProfile, ApiTokens, WelcomeWidget, UserStatsWidget, RecentApiTokensWidget, LatestPostsWidget
│   ├── Helpers/                  # helpers.php (setting, media_url, media_thumb_url, storage_image, format_date)
│   ├── Http/
│   │   ├── Controllers/          # Controladores Web (incl. FileController, FileThumbnailController, RobotsController), Auth y API v1 (BaseApiController)
│   │   ├── Middleware/           # SetLocale, SecurityHeaders, EnsureUserIsActive, EnsureUserIsActiveAdmin
│   │   ├── Requests/             # FormRequests Web, Auth, Api/V1 (incl. Content/*) y Concerns/NormalizesEmailInput
│   │   └── Resources/            # CategoryResource, ContentEntryResource, FileResource, SocialImageResource, PageResource, PostResource, TagResource, TokenResource, UserResource
│   ├── Jobs/                     # SendTrackedEmailJob
│   ├── Mail/                     # ContactMail, WelcomeMail, GenericMail
│   ├── Models/                   # User, Post, Page, Category, Tag, File, FileThumbnail, Slide, Section, Setting, SentEmail
│   ├── Policies/                 # Políticas de autorización por modelo
│   ├── Providers/
│   │   └── Filament/             # AdminPanelProvider (/admin), PanelUserProvider (/panel)
│   ├── Rules/                    # Reglas de validación personalizadas (Recaptcha, ValidContentFile)
│   ├── Services/                 # ContentIngestion/*, EmailService, FileStorageService, HtmlSanitizerService, ImageProcessingService, LlmsTxtService, MarkdownService, SeoService, SettingService, SitemapService
│   ├── Support/                  # ApiResponse
│   ├── Traits/                   # HasSlug, HasStatus, HasSeo, HasFiles, HasTags, HasGenericImages, BelongsToUser, CleansUpStorageFiles, InvalidatesAdminDashboardCache, SanitizesHtmlContent
│   └── View/Components/          # GuestLayout
├── bootstrap/                    # Arranque del framework y configuración de proveedores
├── config/                       # Archivos de configuración (app, database, locales, trustedproxy, services, scribe, etc.)
├── database/
│   ├── factories/                # Factorías de modelos para tests
│   ├── migrations/               # Migraciones comentadas de PostgreSQL
│   └── seeders/                  # DatabaseSeeder, DummyDataSeeder, UserSeeder, SettingSeeder, CategorySeeder, PageSeeder, PostSeeder, SlideSeeder, SectionSeeder
├── docs/
│   ├── apis/                     # Documentación técnica oficial externa de APIs
│   ├── auditorias/               # Auditorías solicitadas de código (gitignored)
│   ├── deploys/                  # Nginx, Apache, Supervisor, Crontab y script deploy.sh
│   ├── info/                     # Documentación técnica viva de módulos, DESIGN.md, COMPONENTS.md, commands.md
│   │   └── apis/                 # Documentación de integración de APIs en la aplicación
│   └── planning/                 # Historial de planificación y dudas/ (gitignored)
│       └── dudas/                # Registro de dudas y decisiones técnicas
├── lang/                         # Archivos de idioma es/, en/ y lang/es.json
├── public/                       # Punto de entrada público index.php, imágenes, logos, llms.txt y storage/
├── resources/
│   ├── css/                      # app.css (Tailwind CSS v4 + Figtree autoalojada) y filament/admin/theme.css
│   ├── js/                       # app.js y componentes
│   └── views/                    # Plantillas Blade (auth/, components/, layouts/, posts/, pages/, errors/, etc.)
├── routes/                       # web.php, auth.php, api.php, console.php
└── tests/                        # Tests Feature y Unit sobre PostgreSQL 18 (Auth, Web, Admin, Panel, Api, Console, Unit)
```

---

## 11. Mapa Completo de Rutas

### Rutas Web Públicas
- `GET  /` (`home`): Portada principal del sitio con carrusel, secciones dinámicas y novedades.
- `GET  /blog` (`blog.index`): Listado paginado de posts publicados con filtro por categoría (`?category=`) y búsqueda (`?q=`).
- `GET  /blog/{slug}` (`blog.show`): Vista detallada de un artículo de blog.
- `GET  /pages/{slug}` (`pages.show`): Vista de página de contenido dinámico o legal.
- `GET  /contact` (`contact`): Formulario de contacto con rate limiting y reCAPTCHA v3.
- `POST /contact` (`contact.send`): Envío del formulario de contacto (`throttle:10,1`).
- `GET  /about` (`about`): Página institucional Sobre Nosotros.
- `GET  /privacy` (`privacy`): Política de privacidad.
- `GET  /cookies` (`cookies`): Política de cookies.
- `GET  /terms` (`terms`): Términos y condiciones de uso.
- `GET  /robots.txt` (`robots`): Directivas dinámicas de rastreo y URL del sitemap adaptadas a `APP_URL`.
- `GET  /lang/{locale}` (`language.switch`): Cambio de idioma activo en sesión.
- `GET  /admin/logs/download/{filename}` (`admin.logs.download`): Descarga segura de archivo de log (`auth`, `throttle:20,1`, solo admin activo).
- `GET  /file/get/{module}/{id}/{slug?}` (`file.get`), `/file/download/...` (`file.download`), `/file/resize/.../{width}/{slug?}` (`file.resize`), `/file/thumbnail/get/...` (`file.thumbnail.get`), `DELETE /file/{id}` (`file.destroy`): Servicio controlado de archivos y miniaturas con control de privacidad e imágenes genéricas.
- `GET  /up`: Health check nativo de Laravel.

### Rutas de Autenticación Web (`routes/auth.php`)
- `GET  /login` (`login`): Pantalla de inicio de sesión.
- `POST /login`: Procesamiento de login (`throttle:10,1`, reCAPTCHA v3, requiere `is_active = true`).
- `POST /logout` (`logout`): Cierre de sesión y revocación.
- `GET  /register` (`register`): Pantalla de registro de usuario.
- `POST /register`: Registro de nuevo usuario (`throttle:10,1`, reCAPTCHA v3, aceptación RGPD obligatoria).
- `GET  /forgot-password` (`password.request`): Solicitud de recuperación de contraseña.
- `POST /forgot-password` (`password.email`): Envío del enlace de recuperación (`throttle:10,1`, reCAPTCHA v3).
- `GET  /reset-password/{token}` (`password.reset`): Formulario de restablecimiento.
- `POST /reset-password` (`password.store`): Procesamiento de nueva contraseña (`throttle:10,1`, reCAPTCHA v3).
- `GET  /verify-email` (`verification.notice`): Aviso de verificación de email.
- `GET  /verify-email/{id}/{hash}` (`verification.verify`): Confirmación de email firmado (`signed`, `throttle:6,1`).
- `POST /email/verification-notification` (`verification.send`): Reenvío de confirmación (`throttle:6,1`).
- `GET  /confirm-password` (`password.confirm`): Pantalla de confirmación de contraseña.
- `POST /confirm-password`: Validación de contraseña actual (`throttle:6,1`).
- `PUT  /password` (`password.update`): Actualización de contraseña autenticada (`throttle:6,1`).

### Rutas Panel Admin Filament (`/admin`)
- `GET  /admin` (`filament.admin.pages.dashboard`): Dashboard del administrador con estadísticas y widgets.
- `GET  /admin/login` (`filament.admin.auth.login`): Login específico del panel admin.
- `POST /admin/logout` (`filament.admin.auth.logout`): Cierre de sesión de administración.
- CRUDs de Administración:
  - `/admin/users`: Listado, creación y edición de usuarios.
  - `/admin/posts`: Gestión de artículos de blog y traducciones.
  - `/admin/pages`: Gestión de páginas y metadatos SEO.
  - `/admin/categories`: Gestión de categorías compartidas.
  - `/admin/tags`: Gestión de etiquetas transversales.
  - `/admin/api-tokens`: Emisión y revocación de tokens API para administradores.
  - `/admin/slides`: Gestión de carruseles de imágenes por zona.
  - `/admin/files`: Biblioteca administrativa de archivos gestionados (`alt`/`title`, borrado bajo `FilePolicy`).
  - `/admin/sections`: Gestión de bloques dinámicos de contenido.
  - `/admin/settings`: Ajustes clave-valor globales de la plataforma.
  - `/admin/sent-emails`: Auditoría de emails enviados y errores.
- Acciones de Sistema:
  - `/admin/commands`: Tarjetas centralizadas de mantenimiento (`Limpiar Caché`, `Regenerar Sitemap`, `Regenerar llms.txt`).
  - `/admin/view-logs`: Explorador y visor de logs del sistema.

### Rutas Panel Usuario Filament (`/panel`)
- `GET  /panel` (`filament.panel.pages.dashboard`): Dashboard del usuario con bienvenida y resumen de tokens.
- `GET  /panel/edit-profile` (`filament.panel.pages.edit-profile`): Edición de datos del perfil y contraseña propia.
- `GET  /panel/api-tokens` (`filament.panel.pages.api-tokens`): Creación y revocación de tokens API personales Sanctum.
- `GET  /panel/login`: Login de usuarios al panel.

### Rutas API REST (`/api/v1`)
- **Públicas** (`throttle:60,1` en contenido; rate limit específico en auth):
  - `GET  /api/v1/posts` (`api.v1.posts.index`): Listado de posts publicados.
  - `GET  /api/v1/posts/{slug}` (`api.v1.posts.show`): Detalle de post.
  - `GET  /api/v1/pages` (`api.v1.pages.index`): Listado de páginas.
  - `GET  /api/v1/pages/{slug}` (`api.v1.pages.show`): Detalle de página.
  - `GET  /api/v1/categories` (`api.v1.categories.index`): Listado de categorías activas.
  - `GET  /api/v1/categories/{slug}` (`api.v1.categories.show`): Detalle de categoría por slug.
  - `GET  /api/v1/tags` (`api.v1.tags.index`): Listado de etiquetas activas.
  - `GET  /api/v1/tags/{slug}` (`api.v1.tags.show`): Detalle de etiqueta por slug.
  - `POST /api/v1/auth/register` (`api.v1.auth.register`, `throttle:5,1`): Registro de usuario vía API.
  - `POST /api/v1/auth/login` (`api.v1.auth.login`, `throttle:10,1`): Obtención de Bearer token.
  - `POST /api/v1/auth/forgot-password` (`api.v1.auth.forgot-password`, `throttle:3,1`): Recuperación de password vía API.
  - `POST /api/v1/auth/reset-password` (`api.v1.auth.reset-password`, `throttle:5,1`): Restablecimiento de password vía API.
- **Autenticadas (Bearer token, `auth:sanctum`)**:
  - `GET    /api/v1/auth/user` (`api.v1.auth.user`, `ability:session,profile:read`, `throttle:60,1`): Datos del usuario autenticado.
  - `POST   /api/v1/auth/logout` (`api.v1.auth.logout`, `throttle:60,1`): Revocación del token activo.
  - `GET    /api/v1/user/tokens` (`api.v1.tokens.index`, `ability:session`, `throttle:20,1`): Listado de tokens propios.
  - `POST   /api/v1/user/tokens` (`api.v1.tokens.store`, `ability:session`, `throttle:20,1`): Generación de nuevo token API.
  - `DELETE /api/v1/user/tokens/{tokenId}` (`api.v1.tokens.destroy`, `ability:session`, `throttle:20,1`): Eliminación de token (`204 No Content`).
- **Ingesta de Contenidos (`auth:sanctum`, `ability:content:write`, `admin.active`)**:
  - `GET    /api/v1/content/collections` (`api.v1.content.collections`): Descubrimiento de colecciones registradas.
  - `POST   /api/v1/content/media` (`api.v1.content.media.store`, `throttle:30,1`): Subida y optimización WebP en `files` (admite `deduplicate=true` por SHA-256).
  - `GET    /api/v1/content/media/{file}` (`api.v1.content.media.show`): Consulta de metadatos y miniaturas de un `File`.
  - `PATCH  /api/v1/content/media/{file}` (`api.v1.content.media.update`, `throttle:30,1`): Edición de `alt`/`title` (admite `null`) sin reescribir el archivo físico.
  - `POST   /api/v1/content/media/{file}/replace` (`api.v1.content.media.replace`, `throttle:30,1`): Reemplazo in-place de píxeles manteniendo `id` y URLs.
  - `DELETE /api/v1/content/media/{file}` (`api.v1.content.media.destroy`, `throttle:30,1`): Eliminación autorizada del archivo y sus miniaturas (`204 No Content`).
  - `GET    /api/v1/content/{collection}` (`api.v1.content.index`): Listado paginado de sincronización (incluye borradores e inactivas).
  - `GET    /api/v1/content/{collection}/{slug}` (`api.v1.content.show`): Consulta de entrada (incluidos borradores).
  - `POST   /api/v1/content/{collection}` (`api.v1.content.store`): Creación estricta (`409` si slug duplicado).
  - `PUT    /api/v1/content/{collection}/{slug}` (`api.v1.content.update`): Actualización completa del `locale`.
  - `PATCH  /api/v1/content/{collection}/{slug}` (`api.v1.content.patch`): Actualización parcial o por idioma.
  - `DELETE /api/v1/content/{collection}/{slug}` (`api.v1.content.destroy`): Borrado lógico (`204 No Content`).
- **Documentación API**:
  - `GET  /docs`: Documentación interactiva de la API (Scribe, `throttle:60,1`).

---

> Creado: 2026-08-26 · Última revisión: 2026-11-23
