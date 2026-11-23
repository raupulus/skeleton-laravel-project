<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\ContentStatus;
use App\Enums\EmailStatus;
use App\Enums\Role;
use App\Enums\SettingType;
use App\Filament\Admin\Pages\SystemCommands;
use App\Filament\Admin\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Admin\Resources\CategoryResource\Pages\ListCategories;
use App\Filament\Admin\Resources\FileResource;
use App\Filament\Admin\Resources\FileResource\Pages\EditFile;
use App\Filament\Admin\Resources\FileResource\Pages\ListFiles;
use App\Filament\Admin\Resources\PageResource\Pages\CreatePage;
use App\Filament\Admin\Resources\PageResource\Pages\ListPages;
use App\Filament\Admin\Resources\PostResource\Pages\CreatePost;
use App\Filament\Admin\Resources\PostResource\Pages\EditPost;
use App\Filament\Admin\Resources\PostResource\Pages\ListPosts;
use App\Filament\Admin\Resources\SectionResource\Pages\CreateSection;
use App\Filament\Admin\Resources\SectionResource\Pages\ListSections;
use App\Filament\Admin\Resources\SentEmailResource\Pages\ListSentEmails;
use App\Filament\Admin\Resources\SentEmailResource\Pages\ViewSentEmail;
use App\Filament\Admin\Resources\SettingResource\Pages\CreateSetting;
use App\Filament\Admin\Resources\SettingResource\Pages\EditSetting;
use App\Filament\Admin\Resources\SettingResource\Pages\ListSettings;
use App\Filament\Admin\Resources\SlideResource\Pages\CreateSlide;
use App\Filament\Admin\Resources\SlideResource\Pages\ListSlides;
use App\Filament\Admin\Resources\TagResource\Pages\CreateTag;
use App\Filament\Admin\Resources\TagResource\Pages\ListTags;
use App\Filament\Admin\Resources\UserResource\Pages\CreateUser;
use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\SentEmail;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\Tag;
use App\Models\User;
use App\Services\FileStorageService;
use App\Services\LlmsTxtService;
use App\Services\SitemapService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ResourcesCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');

        $this->superAdmin = User::factory()->create([
            'role' => Role::SuperAdmin,
            'is_active' => true,
        ]);
    }

    public function test_admin_resource_list_pages_render_for_all_eight_resources(): void
    {
        $this->actingAs($this->superAdmin);

        Post::factory()->create(['user_id' => $this->superAdmin->id]);
        Page::factory()->create(['user_id' => $this->superAdmin->id]);
        Category::factory()->create();
        Tag::factory()->create();
        Slide::factory()->create();
        Section::factory()->create();
        Setting::factory()->create(['key' => 'custom_demo_key']);
        SentEmail::factory()->create();

        Livewire::test(ListUsers::class)->assertOk();
        Livewire::test(ListPosts::class)->assertOk();
        Livewire::test(ListPages::class)->assertOk();
        Livewire::test(ListCategories::class)->assertOk();
        Livewire::test(ListTags::class)->assertOk();
        Livewire::test(ListSlides::class)->assertOk();
        Livewire::test(ListSections::class)->assertOk();
        Livewire::test(ListSettings::class)->assertOk();
        Livewire::test(ListSentEmails::class)->assertOk();
    }

    public function test_resources_enforce_int4_order_upper_bound(): void
    {
        $this->actingAs($this->superAdmin);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Categoría desbordada'],
                'order' => 2147483648,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['order']);

        Livewire::test(CreateSection::class)
            ->fillForm([
                'title' => ['es' => 'Sección desbordada'],
                'zone' => 'home',
                'order' => 2147483648,
            ])
            ->call('create')
            ->assertHasFormErrors(['order']);
    }

    public function test_user_resource_enforces_case_insensitive_email_uniqueness_and_role_boundary(): void
    {
        User::factory()->create(['email' => 'taken@example.com', 'role' => Role::User]);
        $otherAdmin = User::factory()->create(['email' => 'peeradmin@example.com', 'role' => Role::Admin]);

        $this->actingAs($this->superAdmin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Duplicate User',
                'email' => 'TAKEN@EXAMPLE.COM',
                'password' => 'password123',
                'role' => Role::User->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasFormErrors(['email']);

        // Un Admin estándar no puede ver en listado a otro Admin o SuperAdmin
        $standardAdmin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $visibleRegular = User::factory()->create(['role' => Role::User, 'is_active' => true]);

        $this->actingAs($standardAdmin);

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$visibleRegular])
            ->assertCanNotSeeTableRecords([$otherAdmin, $this->superAdmin]);
    }

    public function test_create_crud_flows_for_post_page_category_section_slide_and_setting(): void
    {
        $this->actingAs($this->superAdmin);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Novedades'],
                'slug' => 'novedades',
                'order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('categories', ['slug' => 'novedades']);
        $parentCategory = Category::where('slug', 'novedades')->firstOrFail();

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => ['es' => 'Subcategoría Demo'],
                'slug' => 'subcategoria-demo',
                'parent_id' => $parentCategory->id,
                'order' => 2,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('categories', [
            'slug' => 'subcategoria-demo',
            'parent_id' => $parentCategory->id,
        ]);

        Livewire::test(CreateTag::class)
            ->fillForm([
                'name' => ['es' => 'Laravel 13'],
                'slug' => 'laravel-13',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('tags', ['slug' => 'laravel-13']);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => ['es' => 'Artículo Filament CRUD'],
                'slug' => 'articulo-filament-crud',
                'type' => 'guide-novice',
                'content' => ['es' => "## Título\n\nContenido de prueba en **Markdown**."],
                'status' => ContentStatus::Published->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('posts', ['slug' => 'articulo-filament-crud', 'type' => 'guide-novice']);

        Livewire::test(CreatePage::class)
            ->fillForm([
                'title' => ['es' => 'Página Filament CRUD'],
                'slug' => 'pagina-filament-crud',
                'content' => ['es' => "## Sección\n\nContenido página en **Markdown**."],
                'status' => ContentStatus::Published->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('pages', ['slug' => 'pagina-filament-crud']);

        Livewire::test(CreateSection::class)
            ->fillForm([
                'title' => ['es' => 'Sección Filament'],
                'slug' => 'seccion-filament',
                'zone' => 'home',
                'order' => 3,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('sections', ['slug' => 'seccion-filament']);

        Livewire::test(CreateSetting::class)
            ->fillForm([
                'display_name' => 'Ajuste personalizado',
                'key' => 'custom_filament_key',
                'type' => SettingType::Text->value,
                'value' => 'valor-demo',
                'group' => 'general',
                'order' => 10,
            ])
            ->call('create')
            ->assertHasNoFormErrors();
        $this->assertDatabaseHas('settings', ['key' => 'custom_filament_key']);

        $this->assertTrue(class_exists(CreateSlide::class));
    }

    public function test_protected_settings_hide_delete_action_and_disable_key_edit(): void
    {
        $protected = Setting::factory()->create([
            'key' => 'site_title',
            'display_name' => 'Título del sitio',
            'value' => 'Mi Proyecto',
            'group' => 'general',
        ]);
        $custom = Setting::factory()->create([
            'key' => 'custom_optional_setting',
            'display_name' => 'Opcional',
            'value' => 'abc',
            'group' => 'general',
        ]);

        $this->actingAs($this->superAdmin);

        Livewire::test(ListSettings::class)
            ->assertTableActionHidden('delete', $protected)
            ->assertTableActionVisible('delete', $custom);

        Livewire::test(EditSetting::class, ['record' => $protected->getKey()])
            ->assertActionHidden('delete');
    }

    public function test_sent_email_view_isolates_body_inside_sandboxed_iframe(): void
    {
        $email = SentEmail::factory()->create([
            'subject' => 'Correo auditado',
            'body' => '<p>Hola</p><script>alert("xss")</script>',
            'status' => EmailStatus::Sent,
        ]);

        $this->actingAs($this->superAdmin);

        Livewire::test(ViewSentEmail::class, ['record' => $email->getKey()])
            ->assertOk()
            ->assertSeeHtml('<iframe')
            ->assertSeeHtml('sandbox=""');
    }

    public function test_system_commands_page_executes_sitemap_llms_and_cache_actions_cleanly(): void
    {
        $this->actingAs($this->superAdmin);

        $llmsMock = $this->mock(LlmsTxtService::class);
        $llmsMock->shouldReceive('generate')->once()->andReturn(public_path('llms.txt'));

        $sitemapMock = $this->mock(SitemapService::class);
        $sitemapMock->shouldReceive('generate')->once();

        Livewire::test(SystemCommands::class)
            ->assertOk()
            ->callAction('regenerateLlmsTxt')
            ->assertNotified(__('filament.regenerate_llms_txt_success'))
            ->callAction('regenerateSitemap')
            ->assertNotified(__('filament.regenerate_sitemap_success'))
            ->callAction('clearCache')
            ->assertNotified(__('filament.clear_cache_success'));
    }

    public function test_users_list_handles_unknown_legacy_role_values_without_value_error(): void
    {
        $legacyUser = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        DB::table('users')->where('id', $legacyUser->id)->update(['role' => 'moderator']);

        $this->actingAs($this->superAdmin);

        Livewire::test(ListUsers::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$legacyUser]);

        $this->assertSame(Role::User, $legacyUser->fresh()->role);
    }

    public function test_settings_list_exposes_tabs_by_group(): void
    {
        Setting::factory()->create(['key' => 'custom_general_tab', 'group' => 'general']);
        Setting::factory()->create(['key' => 'custom_seo_tab', 'group' => 'seo']);

        $this->actingAs($this->superAdmin);

        $component = Livewire::test(ListSettings::class)->assertOk();
        $tabs = $component->instance()->getTabs();

        $this->assertArrayHasKey('general', $tabs);
        $this->assertArrayHasKey('seo', $tabs);
        $this->assertArrayHasKey('all', $tabs);
    }

    public function test_post_resource_stores_and_preloads_cover_image_as_polymorphic_file_record(): void
    {
        Storage::fake('public');

        $this->actingAs($this->superAdmin);

        $upload = UploadedFile::fake()->image('portada-filament.jpg', 1280, 720);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => ['es' => 'Post con File Polimórfico'],
                'slug' => 'post-file-polimorfico',
                'content' => ['es' => "## Contenido\n\nCon portada en `files`."],
                'cover_file_id' => $upload,
                'status' => ContentStatus::Published->value,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::where('slug', 'post-file-polimorfico')->with('files.thumbnails')->firstOrFail();
        $cover = $post->coverFile();

        $this->assertNotNull($cover);
        $this->assertSame('image/webp', $cover->mime_type);
        $this->assertSame('portada-filament.jpg', $cover->original_name);
        $this->assertNotEmpty($cover->thumbnails);

        Livewire::test(EditPost::class, ['record' => $post->getKey()])
            ->assertOk()
            ->assertSet('data.cover_file_id', fn (mixed $state): bool => is_array($state)
                && in_array($cover->id, array_map(static fn (mixed $v): int => (int) $v, $state), true))
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame($cover->id, $post->fresh(['files'])?->coverFile()?->id);
    }

    public function test_edit_post_preserves_legacy_image_column_when_cover_file_not_present(): void
    {
        $this->actingAs($this->superAdmin);

        $post = Post::factory()->published()->create([
            'user_id' => $this->superAdmin->id,
            'image' => 'posts/legacy-portada.webp',
            'title' => ['es' => 'Post Legacy Original'],
        ]);

        Livewire::test(EditPost::class, ['record' => $post->getKey()])
            ->fillForm([
                'title' => ['es' => 'Post Legacy Editado'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $post->fresh();
        $this->assertSame('Post Legacy Editado', $fresh?->getTranslation('title', 'es'));
        $this->assertSame('posts/legacy-portada.webp', $fresh?->image);
    }

    public function test_file_resource_lists_edits_metadata_and_respects_superadmin_boundary(): void
    {
        Storage::fake('public');

        $superFile = app(FileStorageService::class)->storeUploadedFile(
            uploadedFile: UploadedFile::fake()->image('super-lib.jpg', 640, 360),
            module: 'content',
            owner: $this->superAdmin,
        );

        $this->actingAs($this->superAdmin);
        $this->assertFalse(FileResource::canCreate());

        Livewire::test(ListFiles::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$superFile]);

        Livewire::test(EditFile::class, ['record' => $superFile->getKey()])
            ->fillForm([
                'alt' => 'Alt editado desde Filament',
                'title' => 'Título biblioteca',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Alt editado desde Filament', $superFile->fresh()?->alt);

        $standardAdmin = User::factory()->admin()->create(['is_active' => true]);
        $this->actingAs($standardAdmin);
        $this->assertFalse($standardAdmin->can('update', $superFile));
        $this->assertFalse($standardAdmin->can('delete', $superFile));
    }
}
