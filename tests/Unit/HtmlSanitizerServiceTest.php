<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\HtmlSanitizerService;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerServiceTest extends TestCase
{
    public function test_enforces_noopener_noreferrer_on_blank_target_links(): void
    {
        $clean = HtmlSanitizerService::sanitize(
            '<p><a href="https://example.com" target="_blank">Externo</a> y <a href="https://example.org" target="_blank" rel="external">Otro</a></p>'
        );

        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
        $this->assertStringContainsString('external noopener noreferrer', $clean);
    }

    public function test_strips_malicious_scripts_handlers_and_preserves_safe_blocks(): void
    {
        $sanitized = HtmlSanitizerService::sanitizeValue([
            [
                'type' => 'text',
                'data' => [
                    'content' => '<h2>Título</h2><script>alert(1)</script><img src="/img.webp" onerror="alert(2)">',
                ],
            ],
        ]);

        $this->assertIsArray($sanitized);
        $html = $sanitized[0]['data']['content'];
        $this->assertStringContainsString('<h2>Título</h2>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }
}
