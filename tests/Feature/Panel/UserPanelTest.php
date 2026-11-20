<?php

declare(strict_types=1);

namespace Tests\Feature\Panel;

use App\Enums\Role;
use App\Enums\TokenAbility;
use App\Filament\Panel\Pages\ApiTokens;
use App\Filament\Panel\Pages\EditProfile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('panel');
    }

    public function test_user_can_update_profile_and_password_revoking_existing_tokens(): void
    {
        $user = User::factory()->create([
            'role' => Role::User,
            'is_active' => true,
            'password' => 'old-password-123',
        ]);
        $user->createToken('existing-token', [TokenAbility::ContentRead->value]);
        $this->assertSame(1, $user->tokens()->count());

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Nombre Actualizado',
                'current_password' => 'old-password-123',
                'password' => 'new-password-456',
                'password_confirmation' => 'new-password-456',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Nombre Actualizado', $user->name);
        $this->assertTrue(Hash::check('new-password-456', $user->password));
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_edit_profile_rejects_passwords_exceeding_128_characters(): void
    {
        $user = User::factory()->create([
            'role' => Role::User,
            'is_active' => true,
            'password' => 'old-password-123',
        ]);
        $tooLong = str_repeat('a', 129);

        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'current_password' => 'old-password-123',
                'password' => $tooLong,
                'password_confirmation' => $tooLong,
            ])
            ->call('save')
            ->assertHasFormErrors(['password']);
    }

    public function test_user_can_create_scoped_token_and_cannot_exceed_quota_or_delete_others(): void
    {
        $user = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $other = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $other->createToken('foreign-token', [TokenAbility::ContentRead->value]);
        $foreignTokenId = $other->tokens()->firstOrFail()->id;

        $this->actingAs($user);

        $component = Livewire::test(ApiTokens::class)
            ->set('tokenName', 'CI Token')
            ->set('selectedAbilities', [TokenAbility::ContentRead->value, TokenAbility::ProfileRead->value])
            ->call('createToken')
            ->assertHasNoErrors();

        $this->assertNotNull($component->get('plainTextToken'));
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'CI Token',
        ]);

        // Intento IDOR sobre token ajeno
        $component->call('deleteToken', $foreignTokenId);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $foreignTokenId]);

        // Llenar cuota hasta 20 tokens activos
        for ($i = 2; $i <= 20; $i++) {
            $user->createToken("extra-{$i}", [TokenAbility::ContentRead->value]);
        }

        $component->set('tokenName', 'Token 21')
            ->call('createToken');

        $this->assertSame(20, $user->tokens()->count());
        $this->assertDatabaseMissing('personal_access_tokens', ['name' => 'Token 21']);
    }
}
