---
name: module-development
description: Guía paso a paso y estándares obligatorios para crear, ampliar o refactorizar módulos CRUD, entidades Eloquent, recursos Filament 5, endpoints API v1, vistas públicas y tests en Skeleton Laravel Project. Úsala siempre que se desarrolle o integre un nuevo módulo de negocio en este proyecto.
---

# Skill de Desarrollo de Módulos (Module Development)

*Última actualización: 2026-11-21*

Esta skill define el protocolo metódico y secuencial que cualquier agente de IA o desarrollador debe ejecutar al crear, refactorizar o extender módulos en **Skeleton Laravel Project**.

Sigue obligatoriamente los 10 pasos en estricto orden cronológico y respeta todas las reglas maestras de `AGENTS.md` (código/tablas/clases/rutas en inglés; comentarios, mensajes de UI y documentación en español; PostgreSQL 18+ obligatorio incluidos tests).

---

## Flujo de Trabajo Secuencial en 10 Pasos

```mermaid
flowchart TD
    S1["Paso 1: Migración PostgreSQL Comentada"] --> S2["Paso 2: Modelo Eloquent y Traits"]
    S2 --> S3["Paso 3: Factory con Estados"]
    S3 --> S4["Paso 4: Filament 5 Resource"]
    S4 --> S5["Paso 5: Policy y Registro en Gate"]
    S5 --> S6["Paso 6: Web, API REST v1 y Vistas Blade"]
    S6 --> S7["Paso 7: Seeder Idempotente"]
    S7 --> S8["Paso 8: Tests sobre PostgreSQL 18"]
    S8 --> S9["Paso 9: Docs, Sitemap y llms.txt"]
    S9 --> S10["Paso 10: Quality Gate y Checklist"]
```

---

### Paso 1: Migración PostgreSQL 18 (`database/migrations/`)
1. Generar la migración en inglés: `YYYY_MM_DD_HHMMSS_create_[table]_table.php`.
2. **Comentarios 100% obligatorios en español**: Toda tabla debe incluir `$table->comment(...)` y cada columna su `->comment(...)`.
3. **Tipos, claves foráneas e índices PostgreSQL 18**:
   - Usar `jsonb` para campos traducibles (`title`, `content`, `excerpt`, `seo_title`, `seo_description`, `seo_keywords`).
   - Clave foránea de autor segura: `$table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate()` (evita destruir contenido al eliminar un usuario).
   - **Slug único parcial con `SoftDeletes`**: no usar `->unique()` plano si la tabla tiene `softDeletes()`; crear un índice único parcial PostgreSQL `WHERE deleted_at IS NULL` para permitir reutilizar slugs eliminados.
   - **Índices compuestos alineados con consultas reales**: p. ej. `['status', 'is_active', 'published_at']` para el scope `publishedAndActive()`.
   - Acotar columnas `order` al rango `INT4` (`0` a `2147483647`).

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_items', function (Blueprint $table) {
            $table->comment('Artículos de prensa y noticias corporativas');
            $table->id()->comment('Identificador único');
            $table->string('slug', 255)->comment('Slug URL amigable único entre registros activos');
            $table->jsonb('title')->comment('Título traducible (es, en)');
            $table->jsonb('content')->nullable()->comment('Contenido HTML enriquecido o bloques (es, en)');
            $table->jsonb('excerpt')->nullable()->comment('Extracto breve traducible (es, en)');
            $table->string('image', 512)->nullable()->comment('Ruta relativa de la imagen principal en disco público');
            $table->string('status', 20)->default('draft')->comment('Estado de publicación: draft, published');
            $table->boolean('is_active')->default(true)->comment('Control de visibilidad global');
            $table->boolean('featured')->default(false)->comment('Indica si el elemento está destacado');
            $table->integer('order')->default(0)->comment('Orden de visualización');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate()->comment('Autor del registro');
            $table->jsonb('seo_title')->nullable()->comment('Título SEO traducible (es, en)');
            $table->jsonb('seo_description')->nullable()->comment('Meta descripción SEO traducible (es, en)');
            $table->jsonb('seo_keywords')->nullable()->comment('Palabras clave SEO traducibles (es, en)');
            $table->timestamp('published_at')->nullable()->comment('Fecha programada de publicación');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación lógica');

            $table->index(['status', 'is_active', 'published_at'], 'idx_news_items_status_active_published');
            $table->index('user_id', 'idx_news_items_user_id');
        });

        DB::statement('CREATE UNIQUE INDEX news_items_slug_unique ON news_items (slug) WHERE deleted_at IS NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('news_items');
    }
};
```

---

### Paso 2: Modelo Eloquent Tipado y Traits (`app/Models/`)
1. Declarar siempre `declare(strict_types=1);` y recordar que `Model::shouldBeStrict()` está activo en la aplicación (evitar lazy loading silencioso y accesos a atributos inexistentes).
2. **PHPDoc de clase exhaustivo**:
   - `@property` para cada columna y enum cast.
   - `@property-read` para relaciones y accessors dinámicos (`$image_url`).
   - `@method static Builder<Modelo> scopeName(...)` para cada scope local.
3. **Reutilizar los traits estándar del proyecto** (`app/Traits/`) según aplique:
   - `HasTranslations` (`spatie/laravel-translatable`) para campos JSON bilingües.
   - `HasSlug` — generación automática de slug en `saving` y protección de unicidad en `restoring`.
   - `HasStatus` — scopes `published()`, `draft()`, `publishedAndActive()` (oculta `published_at` futuro) y helpers `isPublished()`/`isDraft()`.
   - `HasSeo` — `getSeoTitleText()`, `getSeoDescriptionText()`, `getSeoKeywordsText()`.
   - `BelongsToUser` — asigna `user_id` al crear y provee relación `user()`.
   - `SanitizesHtmlContent` — **obligatorio** si tiene campos `RichEditor`/HTML o bloques modulares.
   - `CleansUpStorageFiles` — **obligatorio** si almacena imágenes; elimina archivo original y miniatura `-thumb.webp` tras `DB::afterCommit()`.
   - `InvalidatesAdminDashboardCache` — si afecta a estadísticas del dashboard o enlaces del footer.
   - `SoftDeletes` y `HasFactory`.
4. **Propiedades y Accessor moderno (`Attribute`)**:
   - Definir `$fillable`, `$translatable` y `protected function casts(): array`.
   - Usar `Illuminate\Database\Eloquent\Casts\Attribute` con `media_url()`:

```php
/**
 * Devuelve la URL pública y dinámica de la imagen principal.
 *
 * @return Attribute<string|null, never>
 */
protected function imageUrl(): Attribute
{
    return Attribute::get(
        static fn (mixed $value, array $attributes): ?string => media_url($attributes['image'] ?? null)
    );
}
```

5. **Tipado nativo estricto**: todas las relaciones (`BelongsTo`, `HasMany`, `BelongsToMany`) y scopes (`Builder $query`): `Builder` con genéricos PHPDoc compatibles con Larastan 3.

---

### Paso 3: Factory (`database/factories/`)
1. Crear la factory con traducciones `'es'` y `'en'` y todos los campos inicializados explícitamente (compatible con `Model::shouldBeStrict()`).
2. Declarar estados fluidos reutilizables:
   - `published()`: `status => ContentStatus::Published`, `is_active => true`, `published_at => now()`.
   - `draft()`: `status => ContentStatus::Draft`, `published_at => null`.
   - `featured()`: `featured => true`.
   - `inactive()`: `is_active => false`.

```php
public function published(): static
{
    return $this->state(fn (array $attributes): array => [
        'status' => ContentStatus::Published,
        'is_active' => true,
        'published_at' => now(),
    ]);
}
```

---

### Paso 4: Filament 5 Resource (`app/Filament/Admin/Resources/`)
1. Estructura estándar en inglés:
   - `[Model]Resource.php` y `Pages/`: `List[Models].php`, `Create[Model].php`, `Edit[Model].php`.
   - Sobreescribir `getEloquentQuery(): Builder` aplicando eager loading (`with(...)`) para evitar N+1 y soportar `SoftDeletingScope` cuando corresponda.
2. **Reutilización obligatoria de componentes Filament**:
   - Imágenes: `ImageCropField::make16x9('image', 'news')`, `make8x12()` (verticales) o `make4x3()` (avatares), siempre con `->imageEditor()` y procesamiento servidor (`ImageProcessingService` → WebP, miniatura y borrado EXIF/GPS).
   - Formularios de contenido: `ContentFormComponents::primaryTranslatableText()`, `compactRichEditor()`, `slugField()`, `categoriesSelect()` y `seoSection()`.
3. **Defensas anti-SQL-500 y usabilidad de tabla**:
   - Campos `order`: `->numeric()->minValue(0)->maxValue(2147483647)`.
   - Unicidad de `slug`: `unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->whereNull('deleted_at'))`.
   - Columnas de texto largo con `->wrap()`, `->limit(...)` + `->tooltip(...)` y columnas secundarias `->toggleable(isToggledHiddenByDefault: true)` para mantener `0px` de scroll horizontal en `1280px`.
   - Bulk actions destructivas con `->authorizeIndividualRecords()`.
4. **Traducción integral y notificaciones**:
   - Todos los labels, grupos y acciones con `__('filament.key')` añadidos en **ambos** archivos `lang/es/filament.php` y `lang/en/filament.php`.
   - Notificaciones nativas `Filament\Notifications\Notification::make()->success()->send()` (o `->danger()`).

---

### Paso 5: Policy de Autorización (`app/Policies/`)
1. Crear `app/Policies/[Model]Policy.php` con `declare(strict_types=1);` usando los métodos del modelo `User` (`App\Enums\Role`, **sin** paquetes externos).
2. Regla estándar para módulos de contenido:
   - Todos los métodos (`viewAny`, `view`, `create`, `update`, `delete`, `restore`, `forceDelete`, `deleteAny`, `restoreAny`, `forceDeleteAny`) verifican `$user->isActiveAdmin()` (`admin` y `superadmin` activos y no borrados).
   - Solo operaciones de seguridad sobre cuentas administrativas se restringen a `$user->isActiveSuperAdmin()` (como en `UserPolicy`).
3. Registrar explícitamente la policy con `Gate::policy([Model]::class, [Model]Policy::class)` en `app/Providers/AppServiceProvider.php`.

---

### Paso 6: Controladores (Web / API REST v1), Caché Segura y Vistas Blade
1. **Controlador Web (`app/Http/Controllers/Web/`)**:
   - Eager loading explícito (`with(...)`), `publishedAndActive()` para ocultar borradores/inactivos/programados a futuro y `abort(404)` en slugs inexistentes o páginas vacías (`?page > 1`).
   - SEO dinámico vía `SeoService`: `$seo->fromModel($model)->setType('article')->setBreadcrumbs([...])`.
   - **Caché segura en Laravel 13 (`config/cache.php` → `'serializable_classes' => false`)**: si se usa `Cache::remember()`, almacenar **únicamente arrays escalares** (p. ej. `toBase()->get()->map(static fn (object $row): array => (array) $row)->all()` e hidratar con `Model::hydrate($rows)`), **nunca** modelos ni `Collection` Eloquent, e invalidar la clave de forma determinista en eventos del modelo.
   - **Formularios POST públicos**: aplicar `throttle:10,1` en `routes/web.php`, `FormRequest` dedicado con `App\Rules\Recaptcha`, `<x-recaptcha-script action="..." />`, aceptación RGPD si recopila datos personales y prevención de doble envío con Alpine.js.
2. **API REST v1 (`app/Http/Controllers/Api/V1/`, si el módulo expone API)**:
   - Heredar de `App\Http\Controllers\Api\BaseApiController` y responder con el envelope uniforme de `App\Support\ApiResponse` (`{success, message, data, meta}` y `204 No Content` en `DELETE`).
   - Serializar siempre con un `JsonResource` en `app/Http/Resources/` ocultando campos internos (`user_id`, `deleted_at`) y exponiendo `image_url`.
   - Documentar obligatoriamente cada endpoint con anotaciones `@response` **sintéticas** (`@example.com`, textos ficticios); **nunca** reactivar `ResponseCalls` ni `databaseFirst` en `config/scribe.php`.
   - Aplicar `throttle:60,1` en endpoints públicos y `auth:sanctum` + `ability:` (`App\Enums\TokenAbility`) en endpoints privados.
3. **Vistas Blade (`resources/views/`)**:
   - Extender `layouts.app` con rutas nombradas (`route(...)`, jamás URLs hardcodeadas) y textos 100% traducibles (`__('messages.key')` en `lang/{es,en}/messages.php` + `$model->getTranslation('campo', app()->getLocale())`).
   - Reutilizar obligatoriamente los componentes de `docs/info/COMPONENTS.md`: `<x-primary-button>`, `<x-secondary-button>`, `<x-danger-button>`, `<x-text-input>`, `<x-input-label>`, `<x-input-error>`, `<x-content-blocks>`, `<x-breadcrumbs>`, `<x-pagination>`, `<x-modal>`.
   - Placeholder de imagen válido: `{{ $model->image_url ?? asset('images/default/default_1200x675.webp') }}` (o `media_thumb_url($model->image)` en listados) con `alt`, `width`, `height` y `loading="lazy"`.
   - Accesibilidad y responsive WCAG 2.2 AA: `0px` overflow desde `320px`, sin clases `dark:` huérfanas, objetivos táctiles `min-h-[44px]`, `aria-invalid` y `aria-describedby` en formularios.

---

### Paso 7: Seeder de Demostración (`database/seeders/`)
1. Crear `database/seeders/[Model]Seeder.php` con datos realistas en español e inglés usando `firstOrCreate` (idempotente).
2. Registrar la llamada en `DatabaseSeeder.php` y `DummyDataSeeder.php` (ambos bloqueados automáticamente en `production`).

---

### Paso 8: Tests Automatizados sobre PostgreSQL 18 (`tests/`)
Crear los tests correspondientes (`declare(strict_types=1);` + `RefreshDatabase`, ejecutados sobre PostgreSQL 18 `skeleton_laravel_testing`):
- **Web (`tests/Feature/Web/`)**: listado `200`, detalle publicado `200`, borrador/inactivo/programado a futuro `404`, metadatos SEO y, si usa caché, ronda doble con `Cache::setDefaultDriver('file')`.
- **Admin Filament (`tests/Feature/Admin/`)**: renderizado de listado, creación/edición vía `Livewire::test(...)`, validación de `order` INT4 y slug único, y denegación de acceso a rol `user`.
- **API v1 (`tests/Feature/Api/`, si aplica)**: envelope `{success, message, data, meta}`, ausencia de campos internos, `404` JSON limpio y control de `TokenAbility` si hay endpoints privados.

---

### Paso 9: Documentación Viva, Sitemap, `llms.txt` y Scribe
1. Crear `docs/info/[modulo].md` partiendo de `docs/info/_MODULE_TEMPLATE.md` (los 7 apartados obligatorios).
2. Incluir cabecera `*Última actualización: YYYY-MM-DD*` y pie `> Creado: YYYY-MM-DD · Última revisión: YYYY-MM-DD`.
3. Registrar el nuevo módulo en `docs/info/README.md` y en `AGENTS.md` (tabla índice, estructura de directorios y mapa de rutas).
4. **Si el módulo añade rutas públicas**:
   - Actualizar `App\Services\SitemapService` y ejecutar `php artisan sitemap:generate`.
   - Actualizar `App\Services\LlmsTxtService` y ejecutar `php artisan llms:generate`.
5. **Si el módulo añade endpoints API v1**:
   - Asegurar anotaciones `@response` sintéticas en el controlador y regenerar Scribe en local (sin acceder a datos reales de BD, ya que `ResponseCalls` y `databaseFirst` están desactivados):
     ```bash
     php artisan scribe:generate --force
     ```

---

### Paso 10: Verificación, Build y Checklist Final
Ejecutar en terminal antes de cerrar el commit atómico del módulo:

```bash
# 1. Formateo PSR-12
composer run pint

# 2. Compilar assets si se modificaron vistas Blade, CSS o JS (Tailwind v4 source(none))
pnpm run build

# 3. Quality Gate completo: Pint (--test) + PHPStan/Larastan + PHPUnit sobre PostgreSQL 18
composer run check
```

#### Checklist obligatorio de cierre
- [ ] Migración PostgreSQL 18 comentada, con índice parcial de `slug` y clave foránea `nullOnDelete()`.
- [ ] Modelo tipado (`declare(strict_types=1);`), traits aplicados (`SanitizesHtmlContent`, `CleansUpStorageFiles`, etc.) y accessor `Attribute`.
- [ ] Resource Filament 5 traducido en `es`/`en`, usando `ImageCropField`/`ContentFormComponents` y `maxValue(2147483647)`.
- [ ] Policy registrada en `AppServiceProvider` con `$user->isActiveAdmin()`.
- [ ] Rutas dinámicas, componentes Blade reutilizados, caché escalar compatible con `serializable_classes = false` y WCAG 2.2 AA.
- [ ] Tests pasando al 100% en PostgreSQL 18 (`composer run check` en verde con 0 errores de PHPStan).
- [ ] `docs/info/[modulo].md`, `docs/info/README.md`, `AGENTS.md`, `sitemap.xml`, `public/llms.txt` y Scribe (si aplica) sincronizados.
- [ ] Privacidad verificada (cero correos personales, cero rutas locales privadas) y `git status` limpio tras tests.

---

> Creado: 2026-08-26 · Última revisión: 2026-11-21
