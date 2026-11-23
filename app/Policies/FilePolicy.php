<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\File;
use App\Models\User;

/**
 * Política de autorización para archivos gestionados en la tabla `files`.
 * Los archivos públicos son accesibles para lectura por cualquiera;
 * los archivos privados y las eliminaciones quedan restringidos al propietario o administradores activos.
 */
class FilePolicy
{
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

        return $this->isOwnerOrAdmin($user, $file);
    }

    /**
     * Determina si el usuario puede subir nuevos archivos mediante contratos administrativos.
     */
    public function create(User $user): bool
    {
        return $user->isActiveAdmin();
    }

    /**
     * Determina si el usuario puede eliminar un archivo y sus miniaturas.
     */
    public function delete(User $user, File $file): bool
    {
        return $this->isOwnerOrAdmin($user, $file);
    }

    /**
     * Verifica si el usuario es administrador activo o el propietario literal del archivo.
     */
    private function isOwnerOrAdmin(User $user, File $file): bool
    {
        if ($user->isActiveAdmin()) {
            return true;
        }

        if (! $user->is_active || $user->isDeleted() || $file->user_id === null) {
            return false;
        }

        return (int) $file->user_id === (int) $user->id;
    }
}
