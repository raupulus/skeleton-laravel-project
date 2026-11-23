<?php

declare(strict_types=1);

namespace Tests\Feature\Commands;

use App\Enums\Role;
use App\Enums\TokenAbility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateApiTokenCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_rejects_content_write_for_regular_user_and_allows_for_active_admin(): void
    {
        $user = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->artisan('api:token:create', [
            'email' => $user->email,
            'name' => 'hub-user',
            '--abilities' => TokenAbility::ContentWrite->value,
        ])->assertFailed();

        $this->assertDatabaseMissing('personal_access_tokens', ['name' => 'hub-user']);

        $this->artisan('api:token:create', [
            'email' => $admin->email,
            'name' => 'hub-admin',
            '--abilities' => TokenAbility::ContentWrite->value.','.TokenAbility::ContentRead->value,
            '--expires-days' => 30,
        ])->assertSuccessful();

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $admin->id,
            'name' => 'hub-admin',
        ]);
    }
}
