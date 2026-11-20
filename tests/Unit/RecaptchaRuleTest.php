<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Rules\Recaptcha;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class RecaptchaRuleTest extends TestCase
{
    public function test_logs_warning_in_english_on_network_failure_without_leaking_secrets(): void
    {
        config([
            'services.recaptcha.site_key' => 'secret-site-key-123',
            'services.recaptcha.secret_key' => 'ultra-secret-key-xyz',
        ]);

        $secretToken = 'user-recaptcha-response-token-999';

        Http::fake(static function (): never {
            throw new ConnectionException('Connection timed out after 2000ms');
        });

        Log::shouldReceive('warning')
            ->once()
            ->withArgs(function (string $message, array $context) use ($secretToken): bool {
                $serialized = json_encode($context);

                return $message === 'reCAPTCHA verification request failed.'
                    && ($context['action'] ?? null) === 'contact'
                    && is_string($serialized)
                    && ! str_contains($serialized, 'ultra-secret-key-xyz')
                    && ! str_contains($serialized, $secretToken);
            });

        $failed = false;
        $rule = new Recaptcha('contact');
        $rule->validate('g-recaptcha-response', $secretToken, static function () use (&$failed): void {
            $failed = true;
        });

        $this->assertFalse($failed);
    }
}
