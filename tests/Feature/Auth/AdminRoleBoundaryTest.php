<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\Post;
use App\Models\SentEmail;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoleBoundaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_implements_must_verify_email_and_seeder_marks_users_verified(): void
    {
        $this->assertTrue(is_subclass_of(User::class, MustVerifyEmail::class));

        $this->seed(UserSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $editor = User::where('email', 'editor@example.com')->firstOrFail();

        $this->assertNotNull($admin->email_verified_at);
        $this->assertNotNull($editor->email_verified_at);
    }

    public function test_admin_has_full_access_to_all_non_user_modules(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $post = Post::factory()->create();
        $setting = Setting::factory()->create();
        $sentEmail = SentEmail::factory()->create();

        $this->assertTrue($admin->can('delete', $post));
        $this->assertTrue($admin->can('forceDelete', $post));
        $this->assertTrue($admin->can('delete', $setting));
        $this->assertTrue($admin->can('delete', $sentEmail));
        $this->assertFalse($admin->can('create', SentEmail::class));
        $this->assertFalse($admin->can('update', $sentEmail));
    }

    public function test_admin_cannot_edit_or_delete_other_admins_or_superadmins_but_superadmin_can(): void
    {
        $superAdmin = User::factory()->create(['role' => Role::SuperAdmin, 'is_active' => true]);
        $adminA = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $adminB = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $regularUser = User::factory()->create(['role' => Role::User, 'is_active' => true]);

        // Admin puede gestionar usuarios estándar
        $this->assertTrue($adminA->can('update', $regularUser));
        $this->assertTrue($adminA->can('delete', $regularUser));

        // Admin NUNCA puede editar/eliminar/restaurar a otro Admin ni a SuperAdmin
        $this->assertFalse($adminA->can('update', $adminB));
        $this->assertFalse($adminA->can('delete', $adminB));
        $this->assertFalse($adminA->can('restore', $adminB));
        $this->assertFalse($adminA->can('update', $superAdmin));
        $this->assertFalse($adminA->can('delete', $superAdmin));

        // SuperAdmin puede gestionar a TODOS los usuarios (salvo borrarse a sí mismo)
        $this->assertTrue($superAdmin->can('update', $adminA));
        $this->assertTrue($superAdmin->can('delete', $adminA));
        $this->assertTrue($superAdmin->can('update', $regularUser));
        $this->assertTrue($superAdmin->can('delete', $regularUser));
        $this->assertFalse($superAdmin->can('delete', $superAdmin));
    }
}
