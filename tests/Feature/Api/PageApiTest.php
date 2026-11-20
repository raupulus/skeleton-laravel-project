<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\ContentStatus;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_only_published_and_active_pages(): void
    {
        $published = Page::factory()->published()->create([
            'slug' => 'published-api-page',
            'user_id' => null,
            'image' => 'pages/demo.webp',
        ]);
        Page::factory()->create([
            'slug' => 'draft-api-page',
            'status' => ContentStatus::Draft,
            'is_active' => true,
        ]);
        Page::factory()->published()->create([
            'slug' => 'inactive-api-page',
            'is_active' => false,
        ]);

        $response = $this->getJson(route('api.v1.pages.index'));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $published->slug)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [['id', 'slug', 'title', 'excerpt', 'content', 'image', 'image_url', 'status', 'published_at']],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            ])
            ->assertJsonMissingPath('data.0.user_id')
            ->assertJsonMissingPath('data.0.deleted_at');
    }

    public function test_can_show_published_page_by_slug(): void
    {
        $page = Page::factory()->published()->create([
            'slug' => 'services-api-page',
            'user_id' => null,
        ]);

        $response = $this->getJson(route('api.v1.pages.show', $page->slug));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', $page->slug)
            ->assertJsonMissingPath('data.user_id')
            ->assertJsonMissingPath('data.deleted_at');
    }

    public function test_returns_json_404_for_missing_or_draft_page_without_leaking_model_namespace(): void
    {
        Page::factory()->create([
            'slug' => 'hidden-draft-page',
            'status' => ContentStatus::Draft,
            'is_active' => true,
        ]);

        foreach (['non-existent-page', 'hidden-draft-page'] as $slug) {
            $response = $this->get('/api/v1/pages/'.$slug);

            $response->assertNotFound()
                ->assertHeader('Content-Type', 'application/json')
                ->assertJsonPath('success', false);
            $this->assertStringNotContainsString('App\\Models\\', (string) $response->getContent());
        }
    }
}
