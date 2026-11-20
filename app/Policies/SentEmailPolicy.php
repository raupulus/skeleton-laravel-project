<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\SentEmail;
use App\Models\User;

/**
 * Policy de autorización para el modelo SentEmail.
 * Registro de auditoría inmutable: administradores activos pueden consultar y eliminar, nunca crear ni editar.
 */
class SentEmailPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    public function view(User $user, SentEmail $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SentEmail $model): bool
    {
        return false;
    }

    public function delete(User $user, SentEmail $model): bool
    {
        return $user->isActiveAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }
}
