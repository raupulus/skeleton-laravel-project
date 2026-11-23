<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Tag;
use App\Models\User;

/**
 * Política de autorización para el módulo de etiquetas.
 * Solo los administradores activos pueden gestionar etiquetas en el panel admin.
 */
class TagPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, Tag $tag): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function update(User $user, Tag $tag): bool
    {
        return $user->isActiveAdmin();
    }

    public function delete(User $user, Tag $tag): bool
    {
        return $user->isActiveAdmin();
    }

    public function restore(User $user, Tag $tag): bool
    {
        return $user->isActiveAdmin();
    }

    public function forceDelete(User $user, Tag $tag): bool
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
