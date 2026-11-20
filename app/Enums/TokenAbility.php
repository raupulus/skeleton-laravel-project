<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enum que define los alcances (abilities) permitidos para los tokens Sanctum.
 */
enum TokenAbility: string
{
    case Session = 'session';
    case ContentRead = 'content:read';
    case ProfileRead = 'profile:read';

    /**
     * Devuelve la etiqueta traducida para mostrar en la interfaz de usuario.
     */
    public function label(): string
    {
        return match ($this) {
            self::Session => __('filament.ability_session'),
            self::ContentRead => __('filament.ability_content_read'),
            self::ProfileRead => __('filament.ability_profile_read'),
        };
    }

    /**
     * Alcances seguros asignables a tokens personales creados por usuarios.
     * Nunca incluye el scope privilegiado de sesión.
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
}
