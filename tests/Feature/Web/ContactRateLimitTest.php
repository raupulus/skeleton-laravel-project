<?php

namespace Tests\Feature\Web;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_rate_limiting_triggers_after_excessive_attempts(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'subject' => 'Consulta',
            'message' => 'Mensaje de prueba para rate limiting',
            'privacy' => true,
        ];

        // Realizar 10 peticiones permitidas (deben redirigir con éxito, nunca devolver 500)
        for ($i = 0; $i < 10; $i++) {
            $response = $this->post(route('contact.send'), $payload);
            $response->assertRedirect(route('contact'));
        }

        // La 11ª petición dentro del mismo minuto debe recibir 429 Too Many Requests
        $response = $this->post(route('contact.send'), $payload);
        $response->assertStatus(429);
    }
}
