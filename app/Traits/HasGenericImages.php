<?php

declare(strict_types=1);

namespace App\Traits;

/**
 * Catálogo de imágenes genéricas de respaldo cuando un archivo no existe,
 * no es una imagen válida o el usuario no tiene autorización para verlo.
 */
trait HasGenericImages
{
    /**
     * Mapa clave => ruta relativa dentro de public/.
     *
     * @var array<string, string>
     */
    public static array $genericImages = [
        'error' => 'images/default/errors/error.webp',
        'default' => 'images/default/default_1200x675.webp',
        'not_found' => 'images/default/errors/not_found.webp',
        'not_image' => 'images/default/errors/not_image.webp',
        'not_authorized' => 'images/default/errors/not_authorized.webp',
        'not_allowed' => 'images/default/errors/error.webp',
        'not_available' => 'images/default/errors/not_found.webp',
    ];

    /**
     * Devuelve la ruta absoluta en disco de la imagen genérica solicitada.
     * Garantiza una ruta existente para evitar FileNotFoundException.
     */
    public static function genericImagePath(string $key): string
    {
        $path = public_path(self::$genericImages[$key] ?? self::$genericImages['not_found']);

        if (is_file($path)) {
            return $path;
        }

        $fallbackNotFound = public_path(self::$genericImages['not_found']);
        if (is_file($fallbackNotFound)) {
            return $fallbackNotFound;
        }

        $fallbackDefault = public_path(self::$genericImages['default']);

        return is_file($fallbackDefault) ? $fallbackDefault : $path;
    }

    /**
     * Devuelve la URL pública de la imagen genérica indicada.
     */
    public static function genericImageUrl(string $key): string
    {
        return asset(self::$genericImages[$key] ?? self::$genericImages['not_found']);
    }
}
