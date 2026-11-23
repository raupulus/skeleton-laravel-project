<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Post;
use App\Services\MarkdownService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarkdownServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_converts_gfm_markdown_and_blocks_xss_vectors(): void
    {
        $markdown = <<<'MD'
## Encabezado de prueba

Texto con **negrita** y [enlace seguro](https://example.com).

> Cita importante que debe conservar el símbolo `>` en BD.

| Col A | Col B |
| ----- | ----- |
| 1     | 2     |

<script>alert(1)</script>
<img src="x" onerror="alert(1)">
[Peligro](javascript:alert(1))
MD;

        $html = MarkdownService::toSafeHtml($markdown);

        $this->assertStringContainsString('<h2>Encabezado de prueba</h2>', $html);
        $this->assertStringContainsString('<strong>negrita</strong>', $html);
        $this->assertStringContainsString('<blockquote>', $html);
        $this->assertStringContainsString('<table>', $html);
        $this->assertStringContainsString('https://example.com', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_it_preserves_and_sanitizes_legacy_html_sections(): void
    {
        $legacyHtml = '<p>Skeleton Laravel Project nació como una <strong>base sólida</strong>.<script>alert(1)</script></p><p><a href="javascript:alert(1)">Peligro</a></p>';

        $clean = MarkdownService::toSafeHtml($legacyHtml);

        $this->assertStringContainsString('<p>Skeleton Laravel Project nació como una <strong>base sólida</strong>.</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }

    public function test_post_stores_raw_markdown_without_corrupting_quotes_or_code_blocks_and_renders_on_web(): void
    {
        $rawMarkdown = <<<'MD'
## Guía rápida

> Nota importante con `>` intacto.

```html
<div class="demo">Ejemplo</div>
```
MD;

        $post = Post::factory()->published()->create([
            'slug' => 'post-markdown-nativo',
            'title' => ['es' => 'Post Markdown Nativo', 'en' => 'Native Markdown Post'],
            'content' => ['es' => $rawMarkdown, 'en' => $rawMarkdown],
        ]);

        $fresh = $post->fresh();
        $this->assertNotNull($fresh);
        $this->assertSame($rawMarkdown, $fresh->getTranslation('content', 'es'));

        $this->withSession(['locale' => 'es'])
            ->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('<h2>Guía rápida</h2>', false)
            ->assertSee('<blockquote>', false)
            ->assertSee('<code class="language-html">', false)
            ->assertSee('&lt;div class&#61;&#34;demo&#34;&gt;Ejemplo&lt;/div&gt;', false);
    }
}
