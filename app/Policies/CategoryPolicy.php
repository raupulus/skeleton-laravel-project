<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

/**
 * Policy de autorización para el modelo Category.
 * Administradores activos (admin y superadmin) tienen acceso completo 100%.
 */
class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Category $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Category $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Category $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function restore(User $user, Category $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function forceDelete(User $user, Category $model): bool
    {
        return $user->isActiveAdmin();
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
