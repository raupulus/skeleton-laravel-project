<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\ContentStatus;
use App\Enums\Role;
use App\Enums\TokenAbility;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Tests\TestCase;

class ContentIngestionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ingestion_endpoints_enforce_sanctum_ability_and_active_admin_role(): void
    {
        $regularUser = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $inactiveAdmin = User::factory()->admin()->create(['is_active' => false]);

        $userToken = $regularUser->createToken('user-tok', [TokenAbility::ContentWrite->value])->plainTextToken;
        $readOnlyAdminToken = $admin->createToken('read-tok', [TokenAbility::ContentRead->value])->plainTextToken;
        $inactiveAdminToken = $inactiveAdmin->createToken('inactive-tok', [TokenAbility::ContentWrite->value])->plainTextToken;
        $validAdminToken = $admin->createToken('write-tok', [TokenAbility::ContentWrite->value])->plainTextToken;

        // Sin token -> 401
        $this->getJson('/api/v1/content/collections')->assertUnauthorized();

        // Usuario estándar aunque tenga ability -> 403
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', "Bearer {$userToken}")
            ->getJson('/api/v1/content/collections')
            ->assertForbidden();

        // Admin con solo content:read -> 403
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', "Bearer {$readOnlyAdminToken}")
            ->getJson('/api/v1/content/collections')
            ->assertForbidden();

        // Admin inactivo -> 403
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', "Bearer {$inactiveAdminToken}")
            ->getJson('/api/v1/content/collections')
            ->assertForbidden();

        // Admin activo con content:write -> 200
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', "Bearer {$validAdminToken}")
            ->getJson('/api/v1/content/collections')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['key' => 'blog', 'aliases' => ['posts']])
            ->assertJsonFragment(['key' => 'pages']);
    }

    public function test_media_upload_accepts_images_and_rejects_svg(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create(['is_active' => true]);
        $token = $admin->createToken('media-tok', [TokenAbility::ContentWrite->value])->plainTextToken;

        $image = $this->makeUploadedJpeg('portada.jpg', 1280, 720);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/v1/content/media', [
                'file' => $image,
                'module' => 'content',
                'alt' => 'Portada LoRa',
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.mime_type', 'image/webp')
            ->assertJsonStructure([
                'data' => ['id', 'url', 'download_url', 'thumbnails' => ['micro', 'small', 'medium', 'normal']],
            ]);

        $svgPath = tempnam(sys_get_temp_dir(), 'svg_api_');
        $this->assertIsString($svgPath);
        file_put_contents($svgPath, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        try {
            $svgUpload = new UploadedFile($svgPath, 'evil.svg', 'image/svg+xml', null, true);

            $this->withHeader('Authorization', "Bearer {$token}")
                ->post('/api/v1/content/media', [
                    'file' => $svgUpload,
                ], ['Accept' => 'application/json'])
                ->assertStatus(422)
                ->assertJsonPath('success', false);
        } finally {
            @unlink($svgPath);
        }
    }

    public function test_full_two_step_ingestion_lifecycle_conflict_patch_locales_publish_and_delete(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create(['is_active' => true]);
        $token = $admin->createToken('hub-sync', [TokenAbility::ContentWrite->value])->plainTextToken;
        $headers = ['Authorization' => "Bearer {$token}"];

        // Paso 1: subir portada, imagen inline y galería
        $coverResp = $this->withHeaders($headers)
            ->post('/api/v1/content/media', ['file' => $this->makeUploadedJpeg('cover.jpg', 1200, 675), 'alt' => 'Portada'], ['Accept' => 'application/json'])
            ->assertCreated();
        $coverId = (int) $coverResp->json('data.id');

        $inlineResp = $this->withHeaders($headers)
            ->post('/api/v1/content/media', ['file' => $this->makeUploadedJpeg('esquema.jpg', 800, 500)], ['Accept' => 'application/json'])
            ->assertCreated();
        $inlineId = (int) $inlineResp->json('data.id');
        $inlineUrl = (string) $inlineResp->json('data.url');

        $galleryResp = $this->withHeaders($headers)
            ->post('/api/v1/content/media', ['file' => $this->makeUploadedJpeg('galeria.jpg', 800, 600)], ['Accept' => 'application/json'])
            ->assertCreated();
        $galleryId = (int) $galleryResp->json('data.id');

        $rawMarkdown = <<<MD
## Propagación en banda libre

> Recuerda mantener línea de visión directa `>` sin obstáculos.

![Esquema de propagación]({$inlineUrl})

```bash
meshtastic --info
```
MD;

        $payload = [
            'locale' => 'es',
            'slug' => 'guia-antenas-lora',
            'title' => 'Guía de antenas LoRa',
            'type' => 'guide-novice',
            'description' => 'Resumen breve sobre ganancia dBi y propagación.',
            'content' => $rawMarkdown,
            'category' => 'antenas',
            'subcategory' => 'radiofrecuencia',
            'categories' => ['lora', 'hardware'],
            'tag' => 'lora',
            'tags' => ['antenas', 'dbi'],
            'cover_file_id' => $coverId,
            'inline_file_ids' => [$inlineId],
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'gallery' => [
                ['file_id' => $galleryId, 'alt' => 'Vista lateral', 'caption' => 'Mástil en azotea', 'position' => 0],
            ],
            'related_files' => ['media/shared/esquema.webp'],
        ];

        // Paso 2: POST crea en borrador por defecto (usando alias 'posts' -> 'blog')
        $createResp = $this->withHeaders($headers)
            ->postJson('/api/v1/content/posts', $payload)
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.collection', 'blog')
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.type', 'guide-novice')
            ->assertJsonPath('data.cover.id', $coverId)
            ->assertJsonPath('data.gallery.0.id', $galleryId)
            ->assertJsonPath('data.inline_files.0.id', $inlineId);

        $createResp->assertJsonCount(4, 'data.categories');
        $createResp->assertJsonCount(3, 'data.tags');

        $post = Post::where('slug', 'guia-antenas-lora')->firstOrFail();
        $this->assertSame(ContentStatus::Draft, $post->status);
        $this->assertSame($rawMarkdown, $post->getTranslation('content', 'es'));
        $this->assertSame('lora, antenas, dbi', $post->getTranslation('seo_keywords', 'es'));

        // Subcategoría hereda parent_id de la categoría principal y respeta is_primary
        $primaryCat = Category::where('slug', 'antenas')->firstOrFail();
        $subCat = Category::where('slug', 'radiofrecuencia')->firstOrFail();
        $this->assertSame($primaryCat->id, $subCat->parent_id);

        $orderedCats = $post->categories()->get();
        $this->assertTrue((bool) $orderedCats->first()?->pivot->getAttribute('is_primary'));
        $this->assertSame('antenas', $orderedCats->first()?->slug);

        $orderedTags = $post->tags()->get();
        $this->assertTrue((bool) $orderedTags->first()?->pivot->getAttribute('is_primary'));
        $this->assertSame('lora', $orderedTags->first()?->slug);

        // Segundo POST con mismo slug -> 409 Conflict
        $this->withHeaders($headers)
            ->postJson('/api/v1/content/blog', $payload)
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        // GET incluye borradores
        $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog/guia-antenas-lora')
            ->assertOk()
            ->assertJsonPath('data.status', 'draft');

        // PATCH en inglés añade traducción sin pisar español
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/guia-antenas-lora', [
                'locale' => 'en',
                'title' => 'LoRa Antennas Guide',
                'description' => 'Short summary on dBi gain.',
                'content' => "## Free band propagation\n\nEnglish content in **Markdown**.",
            ])
            ->assertOk()
            ->assertJsonPath('data.locale', 'en')
            ->assertJsonPath('data.available_locales', ['es', 'en']);

        $post->refresh();
        $this->assertSame('Guía de antenas LoRa', $post->getTranslation('title', 'es'));
        $this->assertSame('LoRa Antennas Guide', $post->getTranslation('title', 'en'));
        $this->assertSame($rawMarkdown, $post->getTranslation('content', 'es'));

        // PUT publica la entrada y la hace visible en la web pública con Markdown renderizado
        $this->withHeaders($headers)
            ->putJson('/api/v1/content/blog/guia-antenas-lora', array_merge($payload, [
                'status' => 'published',
                'featured' => true,
            ]))
            ->assertOk()
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.featured', true);

        $this->app['auth']->forgetGuards();
        $this->app['auth']->shouldUse('web');

        $this->withSession(['locale' => 'es'])
            ->get(route('blog.show', 'guia-antenas-lora'))
            ->assertOk()
            ->assertSee('<h2>Propagación en banda libre</h2>', false)
            ->assertSee('<blockquote>', false)
            ->assertSee($inlineUrl, false)
            ->assertSee('Mástil en azotea')
            ->assertSee('#Lora')
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('<meta property="og:image:type" content="image/webp">', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta property="og:image:height" content="675">', false);

        // Listado paginado de sincronización (E1) con filtros status, q y updated_since
        $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog?status=published&q=antenas&per_page=10')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.slug', 'guia-antenas-lora')
            ->assertJsonPath('data.0.status', 'published');

        $this->app['auth']->forgetGuards();
        $this->app['auth']->shouldUse('web');

        // El post publicado expone su portada, thumbnails y tags en la API pública y en el blog/home
        $this->getJson(route('api.v1.posts.show', 'guia-antenas-lora'))
            ->assertOk()
            ->assertJsonPath('data.cover.id', $coverId)
            ->assertJsonPath('data.cover.width', 1200)
            ->assertJsonPath('data.cover.height', 675)
            ->assertJsonStructure(['data' => ['cover' => ['thumbnails' => ['micro', 'small', 'medium', 'normal', 'large']], 'tags']]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('file/thumbnail/get/content/', false);

        // Incluso al cambiar el idioma de navegación a inglés, categorías y etiquetas autocreadas muestran texto legible
        $this->withSession(['locale' => 'en'])
            ->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Antenas')
            ->assertSee('Radiofrecuencia');

        $this->withSession(['locale' => 'en'])
            ->get(route('blog.show', 'guia-antenas-lora'))
            ->assertOk()
            ->assertSee('Antenas')
            ->assertSee('#Lora')
            ->assertSee('#Dbi');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('file/thumbnail/get/content/', false);

        // Colección páginas también funciona por contrato (incluyendo youtube_url opcional)
        $this->withHeaders($headers)
            ->postJson('/api/v1/content/pages', [
                'locale' => 'es',
                'slug' => 'pagina-ingesta',
                'title' => 'Página por API',
                'content' => '## Página dinámica',
                'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'status' => 'published',
            ])
            ->assertCreated()
            ->assertJsonPath('data.collection', 'pages')
            ->assertJsonPath('data.youtube_url', 'https://youtu.be/dQw4w9WgXcQ')
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');

        // Una URL que no es de YouTube se rechaza con 422
        $this->withHeaders($headers)
            ->postJson('/api/v1/content/blog', [
                'slug' => 'post-video-invalido',
                'title' => 'Vídeo no válido',
                'content' => 'Texto',
                'youtube_url' => 'https://evil.example/watch?v=12345678901',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('youtube_url');

        $this->assertDatabaseHas('pages', ['slug' => 'pagina-ingesta']);

        // DELETE realiza borrado lógico
        $this->withHeaders($headers)
            ->deleteJson('/api/v1/content/blog/guia-antenas-lora')
            ->assertNoContent();

        $this->assertSoftDeleted('posts', ['slug' => 'guia-antenas-lora']);
    }

    public function test_unknown_categories_and_tags_policy_ignore_skips_missing_terms_and_unknown_collection_returns_404(): void
    {
        config()->set('content_ingestion.unknown_categories_policy', 'ignore');
        config()->set('content_ingestion.unknown_tags_policy', 'ignore');

        Category::factory()->create(['slug' => 'existente']);
        Tag::factory()->create(['slug' => 'tag-existente']);

        $admin = User::factory()->admin()->create(['is_active' => true]);
        $token = $admin->createToken('ignore-tok', [TokenAbility::ContentWrite->value])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/content/inexistente', [
                'slug' => 'algo',
                'title' => 'Algo',
                'content' => 'Texto',
            ])
            ->assertNotFound();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/content/blog', [
                'slug' => 'post-politica-ignore',
                'title' => 'Post con política ignore',
                'content' => 'Contenido **Markdown**.',
                'category' => 'existente',
                'categories' => ['no-existe-esta'],
                'tag' => 'tag-existente',
                'tags' => ['tag-fantasma'],
            ])
            ->assertCreated()
            ->assertJsonCount(1, 'data.categories')
            ->assertJsonCount(1, 'data.tags');

        $this->assertDatabaseMissing('categories', ['slug' => 'no-existe-esta']);
        $this->assertDatabaseMissing('tags', ['slug' => 'tag-fantasma']);
    }

    public function test_contract_rejects_non_image_or_forbidden_private_files_and_supports_media_update_and_replace(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $superAdmin = User::factory()->superadmin()->create(['is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $adminToken = $admin->createToken('admin-write', [TokenAbility::ContentWrite->value])->plainTextToken;
        $superToken = $superAdmin->createToken('super-write', [TokenAbility::ContentWrite->value])->plainTextToken;

        // Subir un PDF válido y un archivo privado del SuperAdmin
        $pdfPath = tempnam(sys_get_temp_dir(), 'pdf_api_');
        $this->assertIsString($pdfPath);
        file_put_contents($pdfPath, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");

        try {
            $pdfUpload = new UploadedFile($pdfPath, 'ficha.pdf', 'application/pdf', null, true);
            $pdfId = (int) $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->post('/api/v1/content/media', ['file' => $pdfUpload], ['Accept' => 'application/json'])
                ->assertCreated()
                ->assertJsonPath('data.is_image', false)
                ->json('data.id');

            $this->app['auth']->forgetGuards();
            $privateSuperId = (int) $this->withHeader('Authorization', "Bearer {$superToken}")
                ->post('/api/v1/content/media', [
                    'file' => $this->makeUploadedJpeg('privado-super.jpg', 900, 600),
                    'is_private' => true,
                ], ['Accept' => 'application/json'])
                ->assertCreated()
                ->json('data.id');

            // Un PDF NO es válido como cover_file_id ni gallery.*.file_id
            $this->app['auth']->forgetGuards();
            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->postJson('/api/v1/content/blog', [
                    'slug' => 'post-con-pdf-en-portada',
                    'title' => 'Post inválido',
                    'content' => 'Texto',
                    'cover_file_id' => $pdfId,
                ])
                ->assertStatus(422)
                ->assertJsonValidationErrors('cover_file_id');

            // Un Admin estándar no puede enlazar ni modificar un archivo privado de un SuperAdmin
            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->postJson('/api/v1/content/blog', [
                    'slug' => 'post-archivo-privado-ajeno',
                    'title' => 'Post con privado ajeno',
                    'content' => 'Texto',
                    'cover_file_id' => $privateSuperId,
                ])
                ->assertStatus(422)
                ->assertJsonValidationErrors('cover_file_id');

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->patchJson("/api/v1/content/media/{$privateSuperId}", ['alt' => 'Secuestrado'])
                ->assertForbidden();

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->getJson("/api/v1/content/media/{$privateSuperId}")
                ->assertForbidden();

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->deleteJson("/api/v1/content/media/{$privateSuperId}")
                ->assertForbidden();

            // Subir imagen propia, consultar, deduplicar por SHA-256, actualizar alt/title y reemplazar in-place
            $reusableJpeg = $this->makeUploadedJpeg('propia.jpg', 800, 600);
            $ownResp = $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->post('/api/v1/content/media', ['file' => $reusableJpeg], ['Accept' => 'application/json'])
                ->assertCreated();
            $ownId = (int) $ownResp->json('data.id');
            $ownUrl = (string) $ownResp->json('data.url');

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->getJson("/api/v1/content/media/{$ownId}")
                ->assertOk()
                ->assertJsonPath('data.id', $ownId);

            // Con deduplicate=true reutiliza el mismo File devolviendo HTTP 200 y el mismo ID
            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->post('/api/v1/content/media', [
                    'file' => $this->makeUploadedJpeg('propia-duplicada.jpg', 800, 600),
                    'deduplicate' => true,
                ], ['Accept' => 'application/json'])
                ->assertOk()
                ->assertJsonPath('data.id', $ownId);

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->patchJson("/api/v1/content/media/{$ownId}", [
                    'alt' => 'Alt <b>limpio</b>',
                    'title' => 'Título actualizado',
                ])
                ->assertOk()
                ->assertJsonPath('data.alt', 'Alt limpio')
                ->assertJsonPath('data.title', 'Título actualizado');

            // Enviar null explícito limpia alt sin borrar title
            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->patchJson("/api/v1/content/media/{$ownId}", ['alt' => null])
                ->assertOk()
                ->assertJsonPath('data.alt', null)
                ->assertJsonPath('data.title', 'Título actualizado');

            // Un JPEG con cabecera válida pero contenido truncado/corrupto responde 422 en lugar de 500
            $corruptPath = tempnam(sys_get_temp_dir(), 'corrupt_jpg_');
            $this->assertIsString($corruptPath);
            file_put_contents($corruptPath, "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00corrupt-payload");

            try {
                $this->withHeader('Authorization', "Bearer {$adminToken}")
                    ->post('/api/v1/content/media', [
                        'file' => new UploadedFile($corruptPath, 'roto.jpg', 'image/jpeg', null, true),
                    ], ['Accept' => 'application/json'])
                    ->assertStatus(422)
                    ->assertJsonPath('success', false);
            } finally {
                @unlink($corruptPath);
            }

            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->post("/api/v1/content/media/{$ownId}/replace", [
                    'file' => $this->makeUploadedJpeg('reemplazo.jpg', 1400, 700),
                ], ['Accept' => 'application/json'])
                ->assertOk()
                ->assertJsonPath('data.id', $ownId)
                ->assertJsonPath('data.url', $ownUrl)
                ->assertJsonPath('data.width', 1400)
                ->assertJsonPath('data.height', 700);

            // Borrado del archivo multimedia propio vía API (204)
            $this->withHeader('Authorization', "Bearer {$adminToken}")
                ->deleteJson("/api/v1/content/media/{$ownId}")
                ->assertNoContent();
            $this->assertDatabaseMissing('files', ['id' => $ownId]);
        } finally {
            @unlink($pdfPath);
        }
    }

    public function test_media_upload_accepts_multipart_string_booleans_and_rejects_invalid_strings(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $token = $admin->createToken('Sync', [TokenAbility::ContentWrite->value])->plainTextToken;

        // "false" en multipart no debe coercer a true ni fallar con 422
        $firstId = $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/v1/content/media', [
                'file' => $this->makeUploadedJpeg('multipart-bool.jpg', 600, 400),
                'is_private' => 'false',
                'deduplicate' => 'false',
            ], ['Accept' => 'application/json'])
            ->assertStatus(201)
            ->assertJsonPath('data.is_private', false)
            ->json('data.id');

        // "true" en multipart activa deduplicación devolviendo 200 con el mismo ID
        $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/v1/content/media', [
                'file' => $this->makeUploadedJpeg('multipart-bool-dup.jpg', 600, 400),
                'is_private' => 'false',
                'deduplicate' => 'true',
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.id', $firstId);

        // "true" en is_private almacena en disco privado
        $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/v1/content/media', [
                'file' => $this->makeUploadedJpeg('multipart-priv.jpg', 600, 400),
                'is_private' => 'true',
            ], ['Accept' => 'application/json'])
            ->assertStatus(201)
            ->assertJsonPath('data.is_private', true);

        // Valores no booleanos siguen fallando con 422
        $this->withHeader('Authorization', "Bearer {$token}")
            ->post('/api/v1/content/media', [
                'file' => $this->makeUploadedJpeg('multipart-bad.jpg', 600, 400),
                'deduplicate' => 'maybe',
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['deduplicate']);
    }

    public function test_patch_preserves_custom_seo_and_status_when_omitted_or_null(): void
    {
        $admin = User::factory()->admin()->create();
        $headers = [
            'Authorization' => 'Bearer '.$admin->createToken('Sync', [TokenAbility::ContentWrite->value])->plainTextToken,
            'Accept' => 'application/json',
        ];

        $this->withHeaders($headers)
            ->postJson('/api/v1/content/blog', [
                'locale' => 'es',
                'slug' => 'entrada-patch-seo',
                'title' => 'Título original',
                'status' => 'published',
                'description' => 'Descripción original',
                'content' => 'Cuerpo inicial en **Markdown**.',
                'seo' => [
                    'title' => 'SEO Título Custom',
                    'description' => 'SEO Descripción Custom',
                    'keywords' => 'seo, custom, keywords',
                ],
            ])
            ->assertStatus(201);

        // PATCH solo con title NO debe sobrescribir seo_title ni otros campos SEO personalizados
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-patch-seo', [
                'locale' => 'es',
                'title' => 'Título editado',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Título editado')
            ->assertJsonPath('data.seo.title', 'SEO Título Custom')
            ->assertJsonPath('data.seo.description', 'SEO Descripción Custom')
            ->assertJsonPath('data.seo.keywords', 'seo, custom, keywords');

        // PATCH solo con seo.description actualiza únicamente description y preserva title y keywords
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-patch-seo', [
                'locale' => 'es',
                'seo' => [
                    'description' => 'SEO Descripción Actualizada',
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.seo.title', 'SEO Título Custom')
            ->assertJsonPath('data.seo.description', 'SEO Descripción Actualizada')
            ->assertJsonPath('data.seo.keywords', 'seo, custom, keywords');

        // PATCH con {"seo": null} y {"status": null} no rompe SEO ni degrada published a draft
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-patch-seo', [
                'locale' => 'es',
                'seo' => null,
                'status' => null,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'published')
            ->assertJsonPath('data.seo.title', 'SEO Título Custom')
            ->assertJsonPath('data.seo.description', 'SEO Descripción Actualizada');

        // PATCH añadiendo traducción inglesa sin seo permite a HasSeo usar title en inglés en vez de filtrar seo_title en español
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-patch-seo', [
                'locale' => 'en',
                'title' => 'English Custom Title',
                'description' => 'English excerpt.',
                'content' => 'English body.',
            ])
            ->assertOk();

        $post = Post::where('slug', 'entrada-patch-seo')->firstOrFail();
        $previousLocale = app()->getLocale();
        try {
            app()->setLocale('en');
            $this->assertSame('English Custom Title', $post->getSeoTitleText());
            $this->assertSame('English excerpt.', $post->getSeoDescriptionText());
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_iso8601_timezone_normalization_timestamps_validation_and_reserved_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $headers = [
            'Authorization' => 'Bearer '.$admin->createToken('Sync', [TokenAbility::ContentWrite->value])->plainTextToken,
            'Accept' => 'application/json',
        ];

        $createdAtIso = '2026-11-20T09:00:00+01:00'; // 08:00:00Z
        $updatedAtIso = '2026-11-23T10:00:00+01:00'; // 09:00:00Z
        $publishedAtIso = '2026-11-22T15:30:00+01:00'; // 14:30:00Z

        $this->withHeaders($headers)
            ->postJson('/api/v1/content/blog', [
                'locale' => 'es',
                'slug' => 'entrada-fechas-tz',
                'title' => 'Entrada con zonas horarias',
                'status' => 'published',
                'content' => 'Contenido de prueba.',
                'published_at' => $publishedAtIso,
                'created_at' => $createdAtIso,
                'updated_at' => $updatedAtIso,
            ])
            ->assertStatus(201);

        $post = Post::where('slug', 'entrada-fechas-tz')->firstOrFail();
        $this->assertSame('2026-11-20T08:00:00+00:00', $post->created_at?->copy()->utc()->toIso8601String());
        $this->assertSame('2026-11-23T09:00:00+00:00', $post->updated_at?->copy()->utc()->toIso8601String());
        $this->assertSame('2026-11-22T14:30:00+00:00', $post->published_at?->copy()->utc()->toIso8601String());

        // updated_since en UTC y con offset negativo (-05:00) debe coincidir exactamente con 09:00:00Z
        $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog?updated_since='.urlencode('2026-11-23T09:00:00Z'))
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog?updated_since='.urlencode('2026-11-23T04:01:00-05:00'))
            ->assertOk()
            ->assertJsonPath('meta.total', 0);

        // PATCH aplica updated_at (incluso sin cambiar el instante) e ignora created_at (inmutable tras POST)
        $newUpdatedAtIso = '2026-11-24T11:15:00+01:00'; // 10:15:00Z
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-fechas-tz', [
                'locale' => 'es',
                'title' => 'Entrada con fechas actualizadas',
                'created_at' => '2020-01-01T00:00:00Z',
                'updated_at' => $newUpdatedAtIso,
            ])
            ->assertOk();

        $post->refresh();
        $this->assertSame('2026-11-20T08:00:00+00:00', $post->created_at?->copy()->utc()->toIso8601String());
        $this->assertSame('2026-11-24T10:15:00+00:00', $post->updated_at?->copy()->utc()->toIso8601String());

        // Repetir PATCH con exactamente el mismo updated_at no debe sobrescribirlo con now()
        $this->withHeaders($headers)
            ->patchJson('/api/v1/content/blog/entrada-fechas-tz', [
                'locale' => 'es',
                'title' => 'Entrada con mismo updated_at',
                'updated_at' => $newUpdatedAtIso,
            ])
            ->assertOk();

        $post->refresh();
        $this->assertSame('2026-11-24T10:15:00+00:00', $post->updated_at?->copy()->utc()->toIso8601String());

        // GET /{collection}/{slug}?locale=xx debe responder 422 (coherente con index)
        $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog/entrada-fechas-tz?locale=xx')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['locale']);

        // Rutas reservadas collections/media nunca deben caer en el wildcard {collection}
        $this->withHeaders($headers)
            ->postJson('/api/v1/content/collections', ['slug' => 'x', 'title' => 'X', 'content' => 'X'])
            ->assertStatus(405);

        $this->withHeaders($headers)
            ->putJson('/api/v1/content/media/42', ['title' => 'X', 'content' => 'X'])
            ->assertStatus(405);

        $this->withHeaders($headers)
            ->getJson('/api/v1/content/media/abc')
            ->assertStatus(404)
            ->assertJsonPath('message', __('messages.api_not_found'));

        $this->withHeaders($headers)
            ->getJson('/api/v1/content/collections/foo')
            ->assertStatus(404)
            ->assertJsonPath('message', __('messages.api_not_found'));
    }

    public function test_taxonomy_preserves_accents_does_not_reparent_existing_roots_and_respects_requested_locale(): void
    {
        $admin = User::factory()->admin()->create();
        $headers = [
            'Authorization' => 'Bearer '.$admin->createToken('Sync', [TokenAbility::ContentWrite->value])->plainTextToken,
            'Accept' => 'application/json',
        ];

        // Categoría raíz y etiqueta bilingües ya existentes en la plataforma
        $existingRoot = Category::factory()->create([
            'parent_id' => null,
            'slug' => 'desarrollo',
            'name' => ['es' => 'Desarrollo', 'en' => 'Development'],
            'description' => ['es' => 'Artículos de desarrollo', 'en' => 'Development articles'],
        ]);

        $existingTag = Tag::factory()->create([
            'slug' => 'seguridad',
            'name' => ['es' => 'Seguridad', 'en' => 'Security'],
            'description' => ['es' => 'Buenas prácticas de seguridad', 'en' => 'Security best practices'],
        ]);

        $this->withHeaders($headers)
            ->postJson('/api/v1/content/blog', [
                'locale' => 'es',
                'slug' => 'entrada-taxonomia-completa',
                'title' => 'Guía de programación moderna',
                'content' => 'Cuerpo de prueba.',
                'category' => 'Programación',
                'subcategory' => 'desarrollo', // Ya existe como categoría raíz: NO debe reparentarse
                'categories' => ['radio-frecuencia', '<b>Redes</b>'],
                'tag' => 'seguridad',
                'tags' => ['Node.js', 'C++', 'LoRaWAN'],
            ])
            ->assertStatus(201);

        // La categoría raíz existente conserva parent_id === null
        $existingRoot->refresh();
        $this->assertNull($existingRoot->parent_id);

        // Nombres con tildes, puntuación y mayúsculas se conservan; kebab-case puro se humaniza; HTML se limpia
        $this->assertSame('Programación', Category::where('slug', 'programacion')->firstOrFail()->getTranslation('name', 'es'));
        $this->assertSame('Radio Frecuencia', Category::where('slug', 'radio-frecuencia')->firstOrFail()->getTranslation('name', 'es'));
        $this->assertSame('Redes', Category::where('slug', 'redes')->firstOrFail()->getTranslation('name', 'es'));

        $this->assertSame('Node.js', Tag::where('slug', 'nodejs')->firstOrFail()->getTranslation('name', 'es'));
        $this->assertSame('C++', Tag::where('slug', 'c')->firstOrFail()->getTranslation('name', 'es'));
        $this->assertSame('LoRaWAN', Tag::where('slug', 'lorawan')->firstOrFail()->getTranslation('name', 'es'));

        // GET con ?locale=en devuelve categorías y etiquetas traducidas al inglés aunque app()->getLocale() sea 'es'
        $response = $this->withHeaders($headers)
            ->getJson('/api/v1/content/blog/entrada-taxonomia-completa?locale=en')
            ->assertOk()
            ->assertJsonPath('data.locale', 'en');

        /** @var list<array<string, mixed>> $categories */
        $categories = $response->json('data.categories');
        $devCategory = collect($categories)->firstWhere('slug', 'desarrollo');
        $this->assertSame('Development', $devCategory['name'] ?? null);
        $this->assertSame('Development articles', $devCategory['description'] ?? null);

        /** @var list<array<string, mixed>> $tags */
        $tags = $response->json('data.tags');
        $secTag = collect($tags)->firstWhere('slug', $existingTag->slug);
        $this->assertSame('Security', $secTag['name'] ?? null);
        $this->assertSame('Security best practices', $secTag['description'] ?? null);
    }

    private function makeUploadedJpeg(string $filename, int $width, int $height): UploadedFile
    {
        $manager = ImageManager::usingDriver(Driver::class);
        $binary = (string) $manager->createImage($width, $height)->fill('2563eb')->encode(new JpegEncoder(85));
        $tmp = tempnam(sys_get_temp_dir(), 'api_img_');
        $this->assertIsString($tmp);
        file_put_contents($tmp, $binary);

        // Registrar limpieza automática al terminar la petición/test
        register_shutdown_function(static function () use ($tmp): void {
            if (is_file($tmp)) {
                @unlink($tmp);
            }
        });

        return new UploadedFile($tmp, $filename, 'image/jpeg', null, true);
    }
}
