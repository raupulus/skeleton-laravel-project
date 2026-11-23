<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Role;
use App\Models\File;
use App\Models\User;

/**
 * Política de autorización para archivos gestionados en la tabla `files`.
 * Respeta estado activo, propiedad individual y frontera Admin vs SuperAdmin.
 */
class FilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    /**
     * Determina si el usuario (o visitante anónimo) puede ver el archivo.
     */
    public function view(?User $user, File $file): bool
    {
        if (! $file->is_private) {
            return true;
        }

        if ($user === null) {
            return false;
        }

        return $this->canManage($user, $file);
    }

    /**
     * Determina si el usuario puede subir nuevos archivos mediante contratos administrativos.
     */
    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    /**
     * Determina si el usuario puede actualizar metadatos o reemplazar los píxeles del archivo.
     */
    public function update(User $user, File $file): bool
    {
        return $this->canManage($user, $file);
    }

    /**
     * Determina si el usuario puede eliminar un archivo y sus miniaturas.
     */
    public function delete(User $user, File $file): bool
    {
        return $this->canManage($user, $file);
    }

    public function forceDelete(User $user, File $file): bool
    {
        return $user->isActiveSuperAdmin();
    }

    /**
     * Verifica si el usuario es propietario activo o administrador respetando la frontera SuperAdmin.
     */
    private function canManage(User $user, File $file): bool
    {
        if (! $user->is_active || $user->isDeleted()) {
            return false;
        }

        if ($file->user_id !== null && (int) $file->user_id === (int) $user->id) {
            return true;
        }

        if (! $user->isAdmin()) {
            return false;
        }

        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($file->user_id === null) {
            return true;
        }

        if ($file->relationLoaded('user') && $file->user instanceof User) {
            return $file->user->role !== Role::SuperAdmin;
        }

        return ! User::query()
            ->whereKey((int) $file->user_id)
            ->where('role', Role::SuperAdmin->value)
            ->exists();
    }
}
