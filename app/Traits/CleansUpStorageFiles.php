<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Trait para eliminar físicamente del disco 'public' los archivos de imagen o avatar
 * asociados a un modelo tras confirmar la transacción en BD (DB::afterCommit).
 */
trait CleansUpStorageFiles
{
    /** @var array<int, array<int, string>> Rutas pendientes de borrar tras confirmar UPDATE */
    private static array $pendingStorageDeletions = [];

    /**
     * Registra los eventos del ciclo de vida del modelo para limpiar archivos huérfanos.
     */
    public static function bootCleansUpStorageFiles(): void
    {
        static::updating(function ($model): void {
            $paths = [];
            foreach ($model->storageFileAttributes() as $attribute) {
                if ($model->isDirty($attribute)) {
                    $original = $model->getOriginal($attribute);
                    if (! empty($original) && is_string($original)) {
                        $paths[] = $original;
                    }
                }
            }

            if ($paths !== []) {
                self::$pendingStorageDeletions[spl_object_id($model)] = $paths;
            }
        });

        static::updated(function ($model): void {
            $objectId = spl_object_id($model);
            $paths = self::$pendingStorageDeletions[$objectId] ?? [];
            unset(self::$pendingStorageDeletions[$objectId]);

            if ($paths !== []) {
                DB::afterCommit(static function () use ($paths): void {
                    Storage::disk('public')->delete($paths);
                });
            }
        });

        $deleteFiles = function ($model): void {
            $paths = [];
            foreach ($model->storageFileAttributes() as $attribute) {
                $path = $model->getAttribute($attribute);
                if (! empty($path) && is_string($path)) {
                    $paths[] = $path;
                }
            }

            if ($paths !== []) {
                DB::afterCommit(static function () use ($paths): void {
                    Storage::disk('public')->delete($paths);
                });
            }
        };

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::forceDeleted($deleteFiles);
        } else {
            static::deleted($deleteFiles);
        }
    }

    /**
     * Atributos del modelo que almacenan rutas de archivo en Storage::disk('public').
     *
     * @return array<int, string>
     */
    protected function storageFileAttributes(): array
    {
        return property_exists($this, 'storageAttributes')
            ? $this->storageAttributes
            : ['image'];
    }
}
