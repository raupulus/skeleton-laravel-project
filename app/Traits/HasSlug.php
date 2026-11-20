<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Trait para la generación automática de slug único a partir del título del modelo.
 * Soporta modelos con SoftDeletes y evita colisiones al restaurar registros eliminados.
 */
trait HasSlug
{
    /**
     * Hook de arranque del trait, registra los listeners de 'saving' y 'restoring'.
     */
    public static function bootHasSlug(): void
    {
        static::saving(function ($model): void {
            if (empty($model->slug)) {
                $source = $model->getSlugSource();

                $value = is_array($source)
                    ? ($source[app()->getLocale()] ?? $source[config('app.fallback_locale')] ?? reset($source) ?: '')
                    : ($source ?? '');

                $baseSlug = Str::limit(Str::slug((string) $value), 240, '');

                if (empty($baseSlug)) {
                    $baseSlug = Str::lower(Str::random(8));
                }

                $model->slug = $model->generateUniqueSlug($baseSlug);
            }
        });

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::restoring(function ($model): void {
                if (! empty($model->slug)) {
                    $model->slug = $model->generateUniqueSlug((string) $model->slug);
                }
            });
        }
    }

    /**
     * Define el campo fuente para generar el slug.
     * Por defecto usa el campo 'title'. Sobreescribir en el modelo si es necesario.
     */
    protected function getSlugSource(): mixed
    {
        return $this->title;
    }

    /**
     * Genera un slug único asegurándose de que no existe entre los registros activos en la BD.
     * Si el slug ya existe, añade un sufijo numérico incremental (-1, -2, etc.).
     */
    protected function generateUniqueSlug(string $slug): string
    {
        $original = Str::limit($slug, 240, '');
        $slug = $original;
        $count = 1;

        $query = static::query();

        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        while ((clone $query)->where('slug', $slug)->exists()) {
            $slug = $original.'-'.$count++;
        }

        return $slug;
    }
}
