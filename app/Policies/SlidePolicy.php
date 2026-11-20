<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Slide;
use App\Models\User;

/**
 * Policy de autorización para el modelo Slide.
 * Administradores activos (admin y superadmin) tienen acceso completo 100%.
 */
class SlidePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Slide $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Slide $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Slide $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function restore(User $user, Slide $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function forceDelete(User $user, Slide $model): bool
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
