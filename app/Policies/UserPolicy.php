<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

/**
 * Policy de autorización para el modelo User.
 * - SuperAdmin puede gestionar a TODOS los usuarios (excepto eliminarse a sí mismo).
 * - Admin solo puede gestionar usuarios estándar (role = user); nunca puede editar,
 *   eliminar ni restaurar a otro Admin o SuperAdmin.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, User $model): bool
    {
        if (! $user->isActiveAdmin()) {
            return false;
        }

        if ($model->isAdmin()) {
            return $user->isActiveSuperAdmin();
        }

        return true;
    }

    public function delete(User $user, User $model): bool
    {
        if (! $user->isActiveAdmin() || $user->id === $model->id) {
            return false;
        }

        if ($model->isAdmin()) {
            return $user->isActiveSuperAdmin();
        }

        return true;
    }

    public function restore(User $user, User $model): bool
    {
        if (! $user->isActiveAdmin()) {
            return false;
        }

        if ($model->isAdmin()) {
            return $user->isActiveSuperAdmin();
        }

        return true;
    }

    public function forceDelete(User $user, User $model): bool
    {
        if (! $user->isActiveAdmin() || $user->id === $model->id) {
            return false;
        }

        if ($model->isAdmin()) {
            return $user->isActiveSuperAdmin();
        }

        return true;
    }

    public function deleteAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function restoreAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }
}
