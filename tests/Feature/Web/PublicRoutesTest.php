<?php

namespace Tests\Feature\Web;

use App\Models\Post;
use App\Models\Section;
use App\Models\Slide;
use App\Models\User;
use Database\Seeders\SectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_blog_page_is_accessible(): void
    {
        $this->get('/blog')->assertStatus(200);
    }

    public function test_about_page_is_accessible(): void
    {
        $this->get('/about')->assertStatus(200);
    }

    public function test_contact_page_is_accessible(): void
    {
        $this->get('/contact')->assertStatus(200);
    }

    public function test_published_post_is_accessible(): void
    {
        $user = User::factory()->create();
        Post::factory()->create(['slug' => 'test-post', 'status' => 'published', 'is_active' => true, 'user_id' => $user->id]);
        $this->get('/blog/test-post')->assertStatus(200);
    }

    public function test_draft_post_returns_404(): void
    {
        $user = User::factory()->create();
        Post::factory()->create(['slug' => 'draft-post', 'status' => 'draft', 'user_id' => $user->id]);
        $this->get('/blog/draft-post')->assertStatus(404);
    }

    public function test_privacy_and_cookies_pages_are_accessible(): void
    {
        $this->get('/privacy')->assertStatus(200);
        $this->get('/cookies')->assertStatus(200);
    }

    public function test_public_routes_render_seo_metadata_and_json_ld(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('application/ld+json', false);
    }

    public function test_seeded_sections_render_markdown_safely_on_home_and_about(): void
    {
        $this->seed(SectionSeeder::class);

        $this->withSession(['locale' => 'es'])
            ->get('/')
            ->assertOk()
            ->assertSee('Diseñado por y para desarrolladores mid-senior', false);

        Section::factory()->create([
            'zone' => 'about',
            'slug' => 'about-md-segura',
            'title' => ['es' => 'Sección Markdown', 'en' => 'Markdown Section'],
            'content' => ['es' => "Texto en **negrita**.\n\n<script>alert(1)</script>"],
            'order' => 99,
        ]);

        $this->withSession(['locale' => 'es'])
            ->get('/about')
            ->assertOk()
            ->assertSee('Skeleton Laravel Project nació como una necesidad', false)
            ->assertSee('<strong>negrita</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_home_renders_slide_carousel_below_panels_and_above_sections(): void
    {
        Cache::flush();

        Slide::factory()->create([
            'zone' => 'home',
            'is_active' => true,
            'title' => ['es' => 'Slide Home Ordenado', 'en' => 'Ordered Home Slide'],
            'order' => 1,
        ]);

        Section::factory()->create([
            'zone' => 'home',
            'title' => ['es' => 'Sección Home Posterior', 'en' => 'Later Home Section'],
            'order' => 1,
        ]);

        $this->withSession(['locale' => 'es'])
            ->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                __('messages.home_panels_title', [], 'es'),
                'Slide Home Ordenado',
                'Sección Home Posterior',
            ]);
    }
}
