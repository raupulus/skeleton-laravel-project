<?php

declare(strict_types=1);

namespace Tests\Feature\Panel;

use App\Enums\Role;
use App\Enums\TokenAbility;
use App\Filament\Admin\Pages\ApiTokens as AdminApiTokens;
use App\Filament\Panel\Pages\ApiTokens;
use App\Filament\Panel\Pages\EditProfile;
use App\Filament\Panel\Widgets\LatestPostsWidget;
use App\Filament\Panel\Widgets\RecentApiTokensWidget;
use App\Filament\Panel\Widgets\UserStatsWidget;
use App\Filament\Panel\Widgets\WelcomeWidget;
use App\Models\Post;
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

    public function test_panel_dashboard_widgets_render_with_user_data_and_recent_posts(): void
    {
        $user = User::factory()->create([
            'name' => 'Usuario Panel',
            'role' => Role::User,
            'is_active' => true,
        ]);
        $user->createToken('Token Panel Test', [TokenAbility::ContentRead->value]);

        Post::factory()->published()->create([
            'slug' => 'novedad-panel-usuario',
            'title' => ['es' => 'Novedad Panel Usuario', 'en' => 'User Panel Update'],
            'published_at' => now()->subHour(),
        ]);

        $this->actingAs($user);

        Livewire::test(WelcomeWidget::class)
            ->assertOk()
            ->assertSee('Usuario Panel')
            ->assertSee($user->email);

        Livewire::test(UserStatsWidget::class)
            ->assertOk()
            ->assertSee('1 / 20');

        Livewire::test(RecentApiTokensWidget::class)
            ->assertOk()
            ->assertSee('Token Panel Test');

        Livewire::test(LatestPostsWidget::class)
            ->assertOk()
            ->assertSee('Novedad Panel Usuario');
    }

    public function test_user_can_soft_delete_own_account_and_last_superadmin_is_protected(): void
    {
        $regularUser = User::factory()->create([
            'role' => Role::User,
            'is_active' => true,
            'password' => 'secret-pass-123',
        ]);
        $regularUser->createToken('token-to-revoke', [TokenAbility::ContentRead->value]);

        $this->actingAs($regularUser);

        // Contraseña incorrecta debe rechazarse
        Livewire::test(EditProfile::class)
            ->set('deletePassword', 'wrong-password')
            ->call('deleteAccount')
            ->assertHasErrors(['deletePassword']);

        $this->assertDatabaseHas('users', ['id' => $regularUser->id, 'deleted_at' => null, 'is_active' => true]);

        // Contraseña correcta desactiva, hace soft-delete y revoca tokens
        Livewire::test(EditProfile::class)
            ->set('deletePassword', 'secret-pass-123')
            ->call('deleteAccount')
            ->assertRedirect(route('home'));

        $regularUser->refresh();
        $this->assertFalse($regularUser->is_active);
        $this->assertNotNull($regularUser->deleted_at);
        $this->assertSame(0, $regularUser->tokens()->count());

        // El único SuperAdmin activo no puede eliminarse a sí mismo
        $onlySuperAdmin = User::factory()->superadmin()->create([
            'is_active' => true,
            'password' => 'super-pass-123',
        ]);

        $this->actingAs($onlySuperAdmin);

        Livewire::test(EditProfile::class)
            ->set('deletePassword', 'super-pass-123')
            ->call('deleteAccount')
            ->assertNotified(__('filament.profile_delete_last_superadmin'));

        $onlySuperAdmin->refresh();
        $this->assertTrue($onlySuperAdmin->is_active);
        $this->assertNull($onlySuperAdmin->deleted_at);
    }

    public function test_regular_user_cannot_assign_content_write_in_panel_and_admin_can_issue_it_in_admin_panel(): void
    {
        $user = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $admin = User::factory()->admin()->create(['is_active' => true]);

        $this->actingAs($user);

        Livewire::test(ApiTokens::class)
            ->set('tokenName', 'Escalated')
            ->set('selectedAbilities', [TokenAbility::ContentWrite->value])
            ->call('createToken')
            ->assertHasErrors(['selectedAbilities.0']);

        $this->actingAs($admin);
        Filament::setCurrentPanel('admin');

        $component = Livewire::test(AdminApiTokens::class)
            ->set('tokenName', 'Hub Sync')
            ->set('selectedAbilities', [TokenAbility::ContentWrite->value])
            ->call('createToken')
            ->assertHasNoErrors();

        $this->assertNotNull($component->get('plainTextToken'));
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $admin->id,
            'name' => 'Hub Sync',
        ]);
    }
}
