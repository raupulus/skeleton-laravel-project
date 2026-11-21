<?php

declare(strict_types=1);

namespace App\Casts;

use App\Enums\Role;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Cast defensivo para App\Enums\Role que evita ValueError ante valores desconocidos
 * o heredados en base de datos, degradando siempre de forma segura a Role::User.
 *
 * @implements CastsAttributes<Role, Role|string|null>
 */
class SafeRoleCast implements CastsAttributes
{
    /**
     * Convierte el valor almacenado en BD a una instancia válida de Role.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): Role
    {
        if ($value instanceof Role) {
            return $value;
        }

        if (is_string($value)) {
            return Role::tryFrom(mb_strtolower(trim($value))) ?? Role::User;
        }

        return Role::User;
    }

    /**
     * Normaliza el valor antes de persistirlo en base de datos.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if ($value instanceof Role) {
            return $value->value;
        }

        if (is_string($value)) {
            return (Role::tryFrom(mb_strtolower(trim($value))) ?? Role::User)->value;
        }

        return Role::User->value;
    }
}
