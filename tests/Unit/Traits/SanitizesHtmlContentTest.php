<?php

namespace Tests\Unit\Traits;

use App\Traits\SanitizesHtmlContent;
use PHPUnit\Framework\TestCase;

class SanitizesHtmlContentTest extends TestCase
{
    public function test_strips_xss_vectors_including_slash_attributes_svg_entities_and_data_uri(): void
    {
        $payloads = [
            '<img/onerror=alert(1) src=x>',
            '<svg/onload=alert(1)>',
            '<a href="&#106;avascript:alert(1)">click</a>',
            '<a href="data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg==">click</a>',
            '<script>alert(1)</script><p>Texto seguro</p>',
        ];

        foreach ($payloads as $payload) {
            $clean = SanitizesHtmlContent::sanitizeHtmlString($payload);

            $this->assertStringNotContainsStringIgnoringCase('onerror', $clean);
            $this->assertStringNotContainsStringIgnoringCase('onload', $clean);
            $this->assertStringNotContainsStringIgnoringCase('javascript:', $clean);
            $this->assertStringNotContainsStringIgnoringCase('data:text/html', $clean);
            $this->assertStringNotContainsStringIgnoringCase('<script', $clean);
            $this->assertStringNotContainsStringIgnoringCase('<svg', $clean);
        }

        $safe = SanitizesHtmlContent::sanitizeHtmlString('<p>Hola <a href="https://example.com">mundo</a></p>');
        $this->assertStringContainsString('<p>Hola <a href="https://example.com">mundo</a></p>', $safe);
    }

    public function test_sanitizes_modular_block_arrays_recursively(): void
    {
        $blocks = [
            [
                'type' => 'text',
                'data' => [
                    'content' => '<p>Seguro</p><script>alert(1)</script><img/onerror=alert(1) src=x>',
                ],
            ],
        ];

        $sanitized = SanitizesHtmlContent::sanitizeValue($blocks);

        $this->assertIsArray($sanitized);
        $this->assertStringContainsString('<p>Seguro</p>', $sanitized[0]['data']['content']);
        $this->assertStringNotContainsString('<script', $sanitized[0]['data']['content']);
        $this->assertStringNotContainsString('onerror', $sanitized[0]['data']['content']);
    }
}
