<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Enums\Role;
use App\Filament\Admin\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Admin\Resources\PostResource\Pages\CreatePost;
use App\Filament\Admin\Resources\UserResource\Pages\CreateUser;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\Slide;
use App\Models\User;
use App\Services\SettingService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Pruebas de regresión para deserialización segura de caché en disco e integridad de consultas y validación.
 */
class CacheSerializationAndIntegrityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que /, /about y /api/v1/categories sobreviven a lecturas cacheadas en el driver file con serializable_classes=false.
     */
    public function test_cached_public_and_api_routes_survive_file_cache_deserialization(): void
    {
        Section::factory()->create([
            'zone' => 'home',
            'slug' => 'sec-home-cache',
            'title' => ['es' => 'Sección Home Caché', 'en' => 'Home Cache Section'],
        ]);
        Section::factory()->create([
            'zone' => 'about',
            'slug' => 'sec-about-cache',
            'title' => ['es' => 'Sección About Caché', 'en' => 'About Cache Section'],
        ]);
        Slide::factory()->create([
            'zone' => 'home',
            'is_active' => true,
            'title' => ['es' => 'Slide Home Caché', 'en' => 'Home Cache Slide'],
        ]);
        Page::factory()->published()->create([
            'slug' => 'guia-destacada',
            'featured' => true,
            'title' => ['es' => 'Guía Destacada Caché', 'en' => 'Featured Guide Cache'],
        ]);
        Category::factory()->active()->create([
            'slug' => 'cat-cache',
            'name' => ['es' => 'Categoría Caché', 'en' => 'Cache Category'],
        ]);

        $previousDriver = Cache::getDefaultDriver();
        $settingService = app(SettingService::class);

        $keys = [
            'sections_home',
            'slides_home',
            'sections_about',
            'footer_featured_pages',
            'categories_cache_version',
            'app_settings',
        ];

        $clearKeys = static function () use ($keys, $settingService): void {
            $version = (int) Cache::get('categories_cache_version', 1);

            foreach ($keys as $key) {
                Cache::forget($key);
            }

            foreach (['es', 'en'] as $locale) {
                Cache::forget("api_categories_v1_{$locale}_p1_pp50");
                Cache::forget("api_categories_v{$version}_{$locale}_p1_pp50");
            }

            $settingService->clearCache();
        };

        try {
            Cache::setDefaultDriver('file');
            $this->assertSame('file', Cache::getDefaultDriver());

            $clearKeys();

            // Primera pasada: calienta la caché en disco con arrays escalares
            $this->withSession(['locale' => 'es'])
                ->get(route('home'))
                ->assertOk()
                ->assertSee('Sección Home Caché')
                ->assertSee('Slide Home Caché')
                ->assertSee('Guía Destacada Caché');

            $this->assertTrue(Cache::has('sections_home'));
            $this->assertTrue(Cache::has('slides_home'));
            $this->assertTrue(Cache::has('footer_featured_pages'));

            // Segunda pasada: lee desde disco bajo config('cache.serializable_classes') === false
            $this->withSession(['locale' => 'es'])
                ->get(route('home'))
                ->assertOk()
                ->assertSee('Sección Home Caché')
                ->assertSee('Guía Destacada Caché');

            $this->withSession(['locale' => 'es'])
                ->get(route('about'))
                ->assertOk()
                ->assertSee('Sección About Caché');

            $this->withSession(['locale' => 'es'])
                ->get(route('about'))
                ->assertOk()
                ->assertSee('Sección About Caché');

            foreach ([1, 2] as $attempt) {
                $this->getJson('/api/v1/categories')
                    ->assertOk()
                    ->assertJsonPath('success', true)
                    ->assertJsonStructure([
                        'success',
                        'message',
                        'data',
                        'meta' => ['current_page', 'per_page', 'total', 'last_page'],
                    ])
                    ->assertJsonFragment(['slug' => 'cat-cache']);
            }
        } finally {
            $clearKeys();
            Cache::setDefaultDriver($previousDriver);
            $settingService->clearCache();
        }
    }

    /**
     * Verifica validación ante desbordamiento de entero, email duplicado insensible a mayúsculas y slug/nombre de categoría.
     */
    public function test_validation_rejects_int_overflow_case_insensitive_duplicate_email_and_duplicate_category_slug(): void
    {
        Filament::setCurrentPanel('admin');

        $superAdmin = User::factory()->superadmin()->create([
            'email' => 'admin@example.com',
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin);

        // order fuera de rango INT4 debe dar error de validación controlado (sin SQL 500)
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Categoría Desbordada'],
                'order' => 9999999999,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['order']);

        // Email duplicado en mayúsculas debe rechazarse de forma controlada
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Duplicado Admin',
                'email' => 'ADMIN@EXAMPLE.COM',
                'password' => 'password123',
                'role' => Role::User->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['email']);

        // Categoría existente con slug explícito
        Category::factory()->create([
            'name' => ['es' => 'Noticias Tech', 'en' => 'Tech News'],
            'slug' => 'noticias-tech',
        ]);

        // Slug explícito duplicado en CreateCategory debe fallar en validación
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Noticias Tech Duplicada'],
                'slug' => 'noticias-tech',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['slug']);

        // Creación rápida desde Post (modal createOption) con slug duplicado debe fallar en validación sin error 500
        $quickCreateAction = TestAction::make('createOption')->schemaComponent('categories', schema: 'form');

        Livewire::test(CreatePost::class)
            ->callAction($quickCreateAction, data: [
                'name' => ['es' => 'Noticias Tech Modal'],
                'slug' => 'noticias-tech',
                'is_active' => true,
            ])
            ->assertHasActionErrors(['slug']);

        // Crear una segunda categoría con el mismo nombre y sin slug explícito genera slug único sin error 500
        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Noticias Tech'],
                'slug' => null,
                'order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('categories', ['slug' => 'noticias-tech-1']);
    }

    /**
     * Verifica que los posts con fecha de publicación futura permanecen ocultos en /blog y /api/v1/posts.
     */
    public function test_future_scheduled_post_is_hidden_from_blog_and_api(): void
    {
        Post::factory()->published()->create([
            'title' => ['es' => 'Post Publicado Pasado', 'en' => 'Past Published Post'],
            'slug' => 'post-pasado',
            'published_at' => now()->subHour(),
        ]);

        Post::factory()->published()->create([
            'title' => ['es' => 'Post Programado Futuro', 'en' => 'Future Scheduled Post'],
            'slug' => 'post-futuro',
            'published_at' => now()->addDay(),
        ]);

        $this->withSession(['locale' => 'es'])
            ->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Post Publicado Pasado')
            ->assertDontSee('Post Programado Futuro');

        $this->getJson('/api/v1/posts')
            ->assertOk()
            ->assertSee('post-pasado')
            ->assertDontSee('post-futuro');
    }

    /**
     * Verifica que / no ejecuta consultas WHERE 0 = 1 y /blog no lanza consultas innecesarias sobre users.
     */
    public function test_home_has_no_empty_where_false_queries_and_blog_does_not_query_users(): void
    {
        $category = Category::factory()->active()->create(['slug' => 'laravel-perf']);
        $post = Post::factory()->published()->create([
            'slug' => 'post-perf',
            'title' => ['es' => 'Post Rendimiento', 'en' => 'Performance Post'],
            'published_at' => now()->subMinutes(10),
        ]);
        $post->categories()->attach($category);

        // Calentar settings y footer cache antes de medir consultas de lectura
        $this->get(route('home'))->assertOk();

        $connection = DB::connection();
        $connection->flushQueryLog();
        $connection->enableQueryLog();

        try {
            $this->get(route('home'))->assertOk();
            $homeQueries = array_column($connection->getQueryLog(), 'query');

            foreach ($homeQueries as $sql) {
                $this->assertFalse(
                    stripos((string) $sql, '0 = 1') !== false,
                    "Se detectó una consulta vacía WHERE 0 = 1 en /: {$sql}"
                );
            }

            $connection->flushQueryLog();

            $this->get(route('blog.index'))->assertOk();
            $blogQueries = array_column($connection->getQueryLog(), 'query');

            foreach ($blogQueries as $sql) {
                $this->assertDoesNotMatchRegularExpression(
                    '/\bfrom\s+["`]?users["`]?/i',
                    (string) $sql,
                    "Se detectó consulta sobrante a users en /blog: {$sql}"
                );
            }
        } finally {
            $connection->disableQueryLog();
            $connection->flushQueryLog();
        }
    }
}
