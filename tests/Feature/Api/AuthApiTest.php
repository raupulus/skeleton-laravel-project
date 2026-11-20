<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_via_api(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test User', 'email' => 'test@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ]);
        $response->assertStatus(201)->assertJsonStructure([
            'success',
            'message',
            'data' => ['user' => ['id', 'name', 'email', 'avatar_url'], 'token'],
            'meta',
        ])->assertJsonPath('success', true);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_user_can_login_via_api(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $response = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertOk()->assertJsonStructure([
            'success',
            'message',
            'data' => ['user' => ['id', 'name', 'email', 'avatar_url'], 'token'],
            'meta',
        ])->assertJsonPath('success', true);
    }

    public function test_inactive_user_gets_generic_auth_failure_without_oracle(): void
    {
        $user = User::factory()->inactive()->create(['password' => bcrypt('password')]);
        $response = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password']);
        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('errors.email.0', __('auth.failed'));
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user = User::factory()->create();
        $response = $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'wrong']);
        $response->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_user_can_logout_via_api(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $response = $this->withHeader('Authorization', "Bearer {$token}")->postJson('/api/v1/auth/logout');
        $response->assertOk()->assertJsonPath('success', true);
    }

    public function test_user_can_get_own_profile(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $response = $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/v1/auth/user');
        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonStructure(['data' => ['avatar_url']]);
    }

    public function test_unauthenticated_user_cannot_access_protected_routes(): void
    {
        $this->getJson('/api/v1/auth/user')
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_email_is_normalized_to_lowercase_on_register_and_login(): void
    {
        $registerResponse = $this->postJson('/api/v1/auth/register', [
            'name' => 'Upper User',
            'email' => 'UPPER.User@Example.COM',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertCreated()->assertJsonPath('data.user.email', 'upper.user@example.com');
        $this->assertDatabaseHas('users', ['email' => 'upper.user@example.com']);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => '  UPPER.USER@EXAMPLE.COM ',
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()->assertJsonPath('data.user.email', 'upper.user@example.com');
    }

    public function test_register_and_login_reject_passwords_longer_than_128_characters(): void
    {
        $tooLongPassword = str_repeat('a', 129);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Long Pass User',
            'email' => 'longpass@example.com',
            'password' => $tooLongPassword,
            'password_confirmation' => $tooLongPassword,
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('password');

        $this->postJson('/api/v1/auth/login', [
            'email' => 'longpass@example.com',
            'password' => $tooLongPassword,
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('password');
    }

    public function test_inactive_user_gets_identical_error_message_to_wrong_password(): void
    {
        $inactive = User::factory()->inactive()->create(['password' => bcrypt('password')]);
        $active = User::factory()->create(['password' => bcrypt('password')]);

        $inactiveResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $inactive->email,
            'password' => 'password',
        ]);
        $wrongPasswordResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $active->email,
            'password' => 'wrong-password',
        ]);

        $inactiveResponse->assertStatus(422);
        $wrongPasswordResponse->assertStatus(422);
        $this->assertSame(
            $wrongPasswordResponse->json('errors.email'),
            $inactiveResponse->json('errors.email')
        );
    }
}
