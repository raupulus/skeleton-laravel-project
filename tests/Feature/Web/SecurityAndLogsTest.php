<?php

namespace Tests\Feature\Web;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndLogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_switcher_blocks_external_open_redirect(): void
    {
        $response = $this->withHeader('Referer', 'https://evil.example.com/phishing')
            ->get(route('language.switch', 'en'));

        $response->assertRedirect(route('home'));
    }

    public function test_security_headers_are_present_without_deprecated_xss_protection(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('X-XSS-Protection');
    }

    public function test_log_download_blocks_non_log_files_and_allows_valid_log_for_admin(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);

        // .gitignore no cumple la restricción *.log de la ruta (404)
        $this->actingAs($admin)
            ->get('/admin/logs/download/.gitignore')
            ->assertNotFound();

        $testLog = storage_path('logs/phpunit-test-download.log');
        file_put_contents($testLog, "line 1\nline 2\n");

        try {
            $this->actingAs($admin)
                ->get(route('admin.logs.download', 'phpunit-test-download.log'))
                ->assertOk();
        } finally {
            @unlink($testLog);
        }
    }
}
