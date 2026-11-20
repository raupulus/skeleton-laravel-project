<?php

namespace Tests\Feature\Commands;

use App\Enums\ContentStatus;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class GenerateLlmsTxtTest extends TestCase
{
    use RefreshDatabase;

    private string $tempPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempPath = storage_path('framework/testing/llms_'.uniqid().'.txt');
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempPath)) {
            File::delete($this->tempPath);
        }

        parent::tearDown();
    }

    public function test_llms_generate_command_runs_successfully_and_creates_valid_structure(): void
    {
        $this->artisan('llms:generate', ['--path' => $this->tempPath])
            ->assertSuccessful();

        $this->assertFileExists($this->tempPath);

        $content = File::get($this->tempPath);
        $this->assertMatchesRegularExpression('/^# .+/m', $content);
        $this->assertMatchesRegularExpression('/^> .+/m', $content);
        $this->assertStringContainsString('## Páginas principales', $content);
        $this->assertStringContainsString('## Documentación y recursos técnicos', $content);
        $this->assertStringContainsString('## Optional', $content);
    }

    public function test_llms_generate_includes_published_content_and_excludes_drafts(): void
    {
        Post::factory()->create([
            'slug' => 'articulo-publicado-llms',
            'title' => ['es' => 'Artículo publicado para LLM', 'en' => 'Published LLM article'],
            'excerpt' => ['es' => 'Resumen del artículo publicado.', 'en' => 'Published summary.'],
            'status' => ContentStatus::Published,
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        Post::factory()->create([
            'slug' => 'articulo-borrador-llms',
            'title' => ['es' => 'Artículo en borrador', 'en' => 'Draft article'],
            'status' => ContentStatus::Draft,
            'is_active' => true,
        ]);

        Page::factory()->create([
            'slug' => 'pagina-dinamica-llms',
            'title' => ['es' => 'Página dinámica pública', 'en' => 'Public dynamic page'],
            'excerpt' => ['es' => 'Descripción de la página dinámica.', 'en' => 'Dynamic page description.'],
            'status' => ContentStatus::Published,
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        $this->artisan('llms:generate', ['--path' => $this->tempPath])
            ->assertSuccessful();

        $content = File::get($this->tempPath);

        $this->assertStringContainsString('## Artículos recientes del blog', $content);
        $this->assertStringContainsString('[Artículo publicado para LLM]', $content);
        $this->assertStringContainsString('/blog/articulo-publicado-llms', $content);
        $this->assertStringNotContainsString('articulo-borrador-llms', $content);

        $this->assertStringContainsString('## Páginas de contenido', $content);
        $this->assertStringContainsString('[Página dinámica pública]', $content);
        $this->assertStringContainsString('/pages/pagina-dinamica-llms', $content);
    }
}
