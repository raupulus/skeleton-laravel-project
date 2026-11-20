<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_filters_by_category_and_search_query_case_insensitively(): void
    {
        $user = User::factory()->create();
        $laravelCategory = Category::factory()->create([
            'slug' => 'laravel',
            'name' => ['es' => 'Laravel', 'en' => 'Laravel'],
            'is_active' => true,
        ]);
        $dockerCategory = Category::factory()->create([
            'slug' => 'docker',
            'name' => ['es' => 'Docker', 'en' => 'Docker'],
            'is_active' => true,
        ]);

        $matchingPost = Post::factory()->published()->create([
            'slug' => 'guia-pg18-laravel',
            'title' => ['es' => 'Guía de PostgreSQL 18 en Laravel', 'en' => 'PostgreSQL 18 Guide in Laravel'],
            'user_id' => $user->id,
        ]);
        $matchingPost->categories()->attach($laravelCategory->id);

        $otherCategoryPost = Post::factory()->published()->create([
            'slug' => 'contenedores-docker',
            'title' => ['es' => 'Contenedores Docker en producción', 'en' => 'Docker containers in production'],
            'user_id' => $user->id,
        ]);
        $otherCategoryPost->categories()->attach($dockerCategory->id);

        $categoryResponse = $this->withSession(['locale' => 'es'])->get(route('blog.index', ['category' => 'laravel']));
        $categoryResponse->assertOk()
            ->assertSee('Guía de PostgreSQL 18 en Laravel')
            ->assertDontSee('Contenedores Docker en producción');

        $searchResponse = $this->withSession(['locale' => 'es'])->get(route('blog.index', ['q' => 'postgresql']));
        $searchResponse->assertOk()
            ->assertSee('Guía de PostgreSQL 18 en Laravel')
            ->assertDontSee('Contenedores Docker en producción')
            ->assertSee('<meta name="robots" content="noindex,follow">', false);

        $combinedResponse = $this->withSession(['locale' => 'es'])->get(route('blog.index', ['category' => 'docker', 'q' => 'postgresql']));
        $combinedResponse->assertOk()
            ->assertSee(__('messages.no_results'));
    }

    public function test_blog_returns_404_when_requesting_empty_out_of_range_page(): void
    {
        Post::factory()->published()->create();

        $this->get(route('blog.index', ['page' => 999]))->assertNotFound();
    }
}
