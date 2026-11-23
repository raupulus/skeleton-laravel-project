<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests para los endpoints públicos de la API de etiquetas.
 */
class TagApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_active_tags(): void
    {
        Tag::factory()->active()->create([
            'slug' => 'laravel',
            'name' => ['es' => 'Laravel', 'en' => 'Laravel'],
        ]);
        Tag::factory()->inactive()->create([
            'slug' => 'oculta',
            'name' => ['es' => 'Oculta', 'en' => 'Hidden'],
        ]);

        $response = $this->getJson('/api/v1/tags');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['slug' => 'laravel'])
            ->assertJsonMissing(['slug' => 'oculta'])
            ->assertJsonStructure(['success', 'message', 'data', 'meta' => ['current_page', 'per_page', 'total', 'last_page']]);
    }

    public function test_show_returns_active_tag_by_slug_and_404_for_inactive_or_missing(): void
    {
        Tag::factory()->active()->create([
            'slug' => 'postgresql',
            'name' => ['es' => 'PostgreSQL', 'en' => 'PostgreSQL'],
        ]);
        Tag::factory()->inactive()->create([
            'slug' => 'borrada',
        ]);

        $this->getJson('/api/v1/tags/postgresql')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', 'postgresql');

        $this->getJson('/api/v1/tags/borrada')->assertNotFound();
        $this->getJson('/api/v1/tags/inexistente')->assertNotFound();
    }
}
