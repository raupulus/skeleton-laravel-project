<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Section;
use App\Models\User;

/**
 * Policy de autorización para el modelo Section.
 * Administradores activos (admin y superadmin) tienen acceso completo 100%.
 */
class SectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Section $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Section $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Section $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function restore(User $user, Section $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function forceDelete(User $user, Section $model): bool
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
