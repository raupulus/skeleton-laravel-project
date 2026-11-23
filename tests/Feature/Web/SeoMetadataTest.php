<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Page;
use App\Models\Post;
use App\Services\FileStorageService;
use App\Services\SeoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_dynamic_robots_txt_reflects_app_url_and_protected_disallows(): void
    {
        $response = $this->get(route('robots'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

        $content = (string) $response->getContent();
        $this->assertStringContainsString('Disallow: /admin', $content);
        $this->assertStringContainsString('Disallow: /panel', $content);
        $this->assertStringContainsString('Disallow: /login', $content);
        $this->assertStringContainsString('Disallow: /register', $content);
        $this->assertStringContainsString('Disallow: /docs', $content);
        $this->assertStringContainsString('Sitemap: '.url('sitemap.xml'), $content);
    }

    public function test_paginated_blog_hreflang_never_emits_double_question_mark(): void
    {
        Post::factory()->count(13)->published()->create();

        $response = $this->get(route('blog.index', ['page' => 2]));

        $response->assertOk()
            ->assertSee('?page=2&amp;lang=es', false)
            ->assertSee('?page=2&amp;lang=en', false);

        $content = (string) $response->getContent();
        $this->assertStringNotContainsString('?page=2?lang=', $content);
    }

    public function test_auth_and_terms_routes_expose_noindex_follow_and_unique_titles(): void
    {
        $loginResponse = $this->get(route('login'));
        $loginResponse->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('<title>'.__('messages.auth_login_title'), false);

        $registerResponse = $this->get(route('register'));
        $registerResponse->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('<title>'.__('messages.auth_register_title'), false);

        $termsResponse = $this->get(route('terms'));
        $termsResponse->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee(__('messages.terms'));
    }

    public function test_seo_service_uses_default_og_dimensions_and_organization_author_fallback(): void
    {
        $seo = new SeoService;
        $data = $seo->setType('article')->setUrl(url('/blog/ejemplo'))->toArray();

        $this->assertStringContainsString('og-preview-1200x630.webp', $data['image']);
        $this->assertSame(1200, $data['imageWidth']);
        $this->assertSame(630, $data['imageHeight']);

        $jsonLd = $seo->toJsonLd();
        $articleNode = $jsonLd['@graph'][1] ?? [];
        $this->assertSame('Organization', $articleNode['author']['@type'] ?? null);
    }

    public function test_static_page_loads_polymorphic_cover_file_open_graph_metadata(): void
    {
        Storage::fake('public');

        $page = Page::factory()->published()->create([
            'slug' => 'about',
            'title' => ['es' => 'Sobre Nosotros', 'en' => 'About Us'],
        ]);

        $file = app(FileStorageService::class)->storeUploadedFile(
            uploadedFile: UploadedFile::fake()->image('about-cover.jpg', 1200, 675),
            module: 'content',
        );
        $page->syncCoverFile($file->id, 'Portada corporativa');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('<meta property="og:image:type" content="image/webp">', false)
            ->assertSee('<meta property="og:image:width" content="1200">', false)
            ->assertSee('<meta property="og:image:height" content="675">', false);
    }
}
