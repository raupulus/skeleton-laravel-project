<?php

namespace Tests\Feature\Api;

use App\Enums\TokenAbility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', [TokenAbility::Session->value])->plainTextToken;
        $response = $this->withHeader('Authorization', "Bearer {$token}")->postJson('/api/v1/user/tokens', ['name' => 'new-token']);
        $response->assertStatus(201)->assertJsonStructure([
            'success',
            'message',
            'data' => ['id', 'name', 'abilities', 'token'],
            'meta',
        ])->assertJsonPath('data.abilities', [TokenAbility::ContentRead->value]);
    }

    public function test_personal_token_without_session_ability_cannot_manage_tokens(): void
    {
        $user = User::factory()->create();
        $personalToken = $user->createToken('scoped', [TokenAbility::ContentRead->value])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$personalToken}")
            ->postJson('/api/v1/user/tokens', ['name' => 'escalated'])
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_user_can_list_own_tokens_without_exposing_secret_hash(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', [TokenAbility::Session->value])->plainTextToken;
        $response = $this->withHeader('Authorization', "Bearer {$token}")->getJson('/api/v1/user/tokens');
        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonMissingPath('data.0.token');
    }

    public function test_user_cannot_exceed_20_active_tokens(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth-token', [TokenAbility::Session->value])->plainTextToken;
        for ($i = 1; $i < 20; $i++) {
            $user->createToken("token-{$i}", [TokenAbility::ContentRead->value]);
        }

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/user/tokens', ['name' => 'token-21'])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_user_can_delete_own_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test', [TokenAbility::Session->value])->plainTextToken;
        $tokenId = $user->tokens()->first()->id;
        $this->withHeader('Authorization', "Bearer {$token}")->deleteJson("/api/v1/user/tokens/{$tokenId}")->assertNoContent();
    }

    public function test_user_cannot_delete_another_users_token(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $owner->createToken('owner-token', [TokenAbility::ContentRead->value]);
        $ownerTokenId = $owner->tokens()->firstOrFail()->id;

        $otherSession = $other->createToken('other-session', [TokenAbility::Session->value])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$otherSession}")
            ->deleteJson("/api/v1/user/tokens/{$ownerTokenId}")
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('personal_access_tokens', ['id' => $ownerTokenId]);
    }

    public function test_token_store_rejects_unallowed_abilities(): void
    {
        $user = User::factory()->create();
        $sessionToken = $user->createToken('session', [TokenAbility::Session->value])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$sessionToken}")
            ->postJson('/api/v1/user/tokens', [
                'name' => 'escalated',
                'abilities' => [TokenAbility::Session->value],
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('abilities.0');

        $this->withHeader('Authorization', "Bearer {$sessionToken}")
            ->postJson('/api/v1/user/tokens', [
                'name' => 'escalated-write',
                'abilities' => [TokenAbility::ContentWrite->value],
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors('abilities.0');
    }

    public function test_active_admin_can_create_token_with_content_write_ability(): void
    {
        $admin = User::factory()->admin()->create(['is_active' => true]);
        $sessionToken = $admin->createToken('admin-session', [TokenAbility::Session->value])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$sessionToken}")
            ->postJson('/api/v1/user/tokens', [
                'name' => 'ingest-cli',
                'abilities' => [TokenAbility::ContentWrite->value],
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.abilities', [TokenAbility::ContentWrite->value]);
    }
}
