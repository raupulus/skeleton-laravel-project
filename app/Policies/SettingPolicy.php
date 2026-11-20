<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;

/**
 * Policy de autorización para el modelo Setting.
 * Administradores activos (admin y superadmin) tienen acceso completo.
 */
class SettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Setting $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Setting $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Setting $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }
}
