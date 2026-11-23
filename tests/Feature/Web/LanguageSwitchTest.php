<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_locale_switch_persists_in_session_and_redirects_to_local_path(): void
    {
        $response = $this->from(route('blog.index'))
            ->get(route('language.switch', 'en'));

        $response->assertRedirect(route('blog.index'));
        $this->assertSame('en', session('locale'));
    }

    public function test_invalid_locale_returns_404(): void
    {
        $this->get('/lang/xx')->assertNotFound();
    }

    public function test_open_redirect_attempts_in_referer_fall_back_to_home(): void
    {
        foreach ([
            'https://evil.com/phish',
            '//evil.com/phish',
            '/\\evil.com/phish',
            'javascript:alert(1)',
        ] as $maliciousReferer) {
            $response = $this->withHeader('Referer', $maliciousReferer)
                ->get(route('language.switch', 'es'));

            $response->assertRedirect(route('home'));
        }
    }

    public function test_footer_renders_english_site_description_when_locale_is_en(): void
    {
        $this->seed(SettingSeeder::class);

        $this->withSession(['locale' => 'en'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Professional base template for Laravel 13 projects')
            ->assertDontSee('Plantilla base profesional para proyectos Laravel 13');
    }
}
