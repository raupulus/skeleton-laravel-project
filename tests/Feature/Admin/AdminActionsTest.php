<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests para las páginas de acciones del panel admin (Comandos y Logs).
 */
class AdminActionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'role' => Role::SuperAdmin,
            'is_active' => true,
        ]);
    }

    /**
     * Verifica que un admin puede acceder a la página centralizada de comandos.
     */
    public function test_admin_can_access_system_commands_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('filament.admin.pages.commands'));
        $response->assertSuccessful();
    }

    /**
     * Verifica que un admin puede acceder a la página de ver logs.
     */
    public function test_admin_can_access_view_logs_page(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('filament.admin.pages.view-logs'));
        $response->assertSuccessful();
    }

    /**
     * Verifica que un usuario normal no puede acceder a las acciones admin.
     */
    public function test_regular_user_cannot_access_admin_actions(): void
    {
        $user = User::factory()->create([
            'role' => Role::User,
            'is_active' => true,
        ]);
        $response = $this->actingAs($user)
            ->get(route('filament.admin.pages.commands'));
        $response->assertForbidden();
    }

    /**
     * Verifica que la ruta de descarga de logs está protegida.
     */
    public function test_log_download_route_requires_admin(): void
    {
        $user = User::factory()->create([
            'role' => Role::User,
            'is_active' => true,
        ]);
        $response = $this->actingAs($user)
            ->get(route('admin.logs.download', 'laravel.log'));
        $response->assertForbidden();
    }
}
