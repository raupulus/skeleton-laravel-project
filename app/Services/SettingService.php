<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Servicio para la gestión de configuraciones de la plataforma.
 * Carga todos los settings desde la base de datos, los cachea durante 1 hora
 * y los memoiza en memoria durante el ciclo de vida de la petición.
 *
 * Uso: app(SettingService::class)->get('site_title', 'Valor por defecto')
 * O mediante el helper global: setting('site_title')
 */
class SettingService
{
    /** @var string Clave de caché donde se almacenan todos los settings */
    private const CACHE_KEY = 'settings_all';

    /** @var int Duración de la caché en segundos (1 hora) */
    private const CACHE_TTL = 3600;

    /** @var array<string, string|null>|null Memoización en memoria por petición */
    private ?array $cached = null;

    /**
     * Obtiene el valor de un setting por su clave respetando sufijo por idioma (`{key}_{locale}`)
     * cuando el idioma activo difiere del predeterminado.
     * Si el setting no existe, devuelve el valor por defecto.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();
        $locale = app()->getLocale();
        $defaultLocale = (string) config('locales.default', 'es');

        if ($locale !== $defaultLocale) {
            $localizedKey = $key.'_'.$locale;
            $localizedValue = $settings[$localizedKey] ?? null;

            if (is_string($localizedValue) && trim($localizedValue) !== '') {
                return $localizedValue;
            }

            if (
                $key === 'site_description'
                && ($settings[$key] ?? null) === __('messages.site_description_default', [], $defaultLocale)
            ) {
                return __('messages.site_description_default', [], $locale);
            }
        }

        return $settings[$key] ?? $default;
    }

    /**
     * Devuelve todos los settings en formato array asociativo clave => valor.
     *
     * @return array<string, string|null>
     */
    public function all(): array
    {
        if ($this->cached !== null) {
            return $this->cached;
        }

        return $this->cached = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function (): array {
            return Setting::query()->pluck('value', 'key')->all();
        });
    }

    /**
     * Limpia la caché de settings (tanto en el store como en memoria).
     */
    public function clearCache(): void
    {
        $this->cached = null;
        Cache::forget(self::CACHE_KEY);
    }
}
