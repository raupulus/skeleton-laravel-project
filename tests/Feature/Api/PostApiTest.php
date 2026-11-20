<?php

namespace Tests\Feature\Api;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_published_posts_and_handle_null_author(): void
    {
        $post = Post::factory()->published()->create([
            'user_id' => null,
            'image' => 'posts/demo.webp',
        ]);

        $response = $this->getJson(route('api.v1.posts.index'));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.slug', $post->slug)
            ->assertJsonPath('data.0.image', 'posts/demo.webp')
            ->assertJsonPath('data.0.author', null)
            ->assertJsonStructure(['success', 'message', 'data', 'meta' => ['current_page', 'per_page', 'total', 'last_page']]);
    }

    public function test_can_show_single_published_post(): void
    {
        $post = Post::factory()->published()->create(['user_id' => null]);

        $response = $this->getJson(route('api.v1.posts.show', $post->slug));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', $post->slug)
            ->assertJsonPath('data.author', null);
    }

    public function test_api_returns_json_404_even_without_accept_json_header(): void
    {
        $response = $this->get('/api/v1/posts/non-existent-slug');

        $response->assertNotFound()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('success', false);
        $this->assertStringNotContainsString('App\\Models\\', (string) $response->getContent());
    }
}
