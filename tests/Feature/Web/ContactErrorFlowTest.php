<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Enums\EmailStatus;
use App\Models\SentEmail;
use App\Services\EmailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactErrorFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_shows_error_flash_and_preserves_input_when_email_service_fails(): void
    {
        $failedLog = SentEmail::factory()->create(['status' => EmailStatus::Failed]);

        $mock = $this->mock(EmailService::class);
        $mock->shouldReceive('send')->once()->andReturn($failedLog);

        $response = $this->post(route('contact.send'), [
            'name' => 'Ana García',
            'email' => 'ana@example.com',
            'subject' => 'Consulta técnica',
            'message' => 'Contenido de la consulta técnica.',
            'privacy' => '1',
        ]);

        $response->assertRedirect(route('contact'))
            ->assertSessionHas('error', __('messages.contact_error'))
            ->assertSessionMissing('success')
            ->assertSessionHasInput('name', 'Ana García')
            ->assertSessionHasInput('email', 'ana@example.com');
    }
}
