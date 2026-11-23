<?php

declare(strict_types=1);

namespace App\Enums;

use App\Models\User;

/**
 * Enum que define los alcances (abilities) permitidos para los tokens Sanctum.
 */
enum TokenAbility: string
{
    case Session = 'session';
    case ContentRead = 'content:read';
    case ContentWrite = 'content:write';
    case ProfileRead = 'profile:read';

    /**
     * Devuelve la etiqueta traducida para mostrar en la interfaz de usuario.
     */
    public function label(): string
    {
        return match ($this) {
            self::Session => __('filament.ability_session'),
            self::ContentRead => __('filament.ability_content_read'),
            self::ContentWrite => __('filament.ability_content_write'),
            self::ProfileRead => __('filament.ability_profile_read'),
        };
    }

    /**
     * Alcances seguros asignables a tokens personales creados por usuarios estándar.
     * Nunca incluye el scope privilegiado de sesión ni escritura de contenidos.
     *
     * @return list<string>
     */
    public static function personalTokenValues(): array
    {
        return [
            self::ContentRead->value,
            self::ProfileRead->value,
        ];
    }

    /**
     * Alcances personales asignables a cuentas administrativas activas.
     *
     * @return list<string>
     */
    public static function adminPersonalTokenValues(): array
    {
        return [
            self::ContentRead->value,
            self::ProfileRead->value,
            self::ContentWrite->value,
        ];
    }

    /**
     * Devuelve los alcances personales permitidos según el rol y estado del usuario.
     *
     * @return list<string>
     */
    public static function allowedPersonalValuesFor(?User $user): array
    {
        if ($user !== null && $user->isActiveAdmin()) {
            return self::adminPersonalTokenValues();
        }

        return self::personalTokenValues();
    }
}
