<?php

namespace App\Models;

use App\Enums\SettingType;
use App\Services\ImageProcessingService;
use App\Services\SettingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo de configuración de la plataforma (patrón key-value).
 * Permite gestionar toda la configuración del sitio desde el backend Filament.
 * Se accede a los valores mediante el helper global setting('key').
 *
 * @property int $id Identificador único
 * @property string $key Clave única de la configuración
 * @property string $display_name Nombre legible para mostrar en el backend
 * @property string|null $value Valor de la configuración
 * @property string|null $details Descripción/ayuda del uso de este setting
 * @property SettingType $type Tipo de dato: text, textarea, image, number, boolean, json
 * @property int $order Orden de visualización dentro del grupo
 * @property string $group Grupo al que pertenece (general, seo, social, contact)
 * @property Carbon|null $created_at Fecha de creación
 * @property Carbon|null $updated_at Fecha de actualización
 *
 * @method static Builder<Setting> byGroup(string $group) Filtra settings por grupo ordenados
 */
class Setting extends Model
{
    use HasFactory;

    /** @var array<int, string> Rutas de imagen pendientes de borrar tras confirmar UPDATE */
    private static array $pendingImageDeletions = [];

    /** @var list<string> Campos asignables en masa */
    protected $fillable = ['key', 'display_name', 'value', 'details', 'type', 'order', 'group'];

    /**
     * Eventos del modelo para invalidar caché de settings y limpiar archivos de imagen huérfanos.
     */
    protected static function booted(): void
    {
        $clearCache = function (): void {
            app(SettingService::class)->clearCache();
        };

        static::updating(function (self $model): void {
            $originalType = $model->getOriginal('type');
            $isImage = $originalType === SettingType::Image || $originalType === SettingType::Image->value;

            if ($isImage && $model->isDirty('value')) {
                $originalValue = $model->getOriginal('value');
                if (is_string($originalValue) && $originalValue !== '') {
                    self::$pendingImageDeletions[spl_object_id($model)] = $originalValue;
                }
            }
        });

        static::updated(function (self $model): void {
            $objectId = spl_object_id($model);
            $oldPath = self::$pendingImageDeletions[$objectId] ?? null;
            unset(self::$pendingImageDeletions[$objectId]);

            if (is_string($oldPath) && $oldPath !== '') {
                $paths = array_values(array_unique(array_filter([
                    $oldPath,
                    ImageProcessingService::thumbnailPath($oldPath),
                ])));
                DB::afterCommit(static function () use ($paths): void {
                    Storage::disk('public')->delete($paths);
                });
            }
        });

        static::saved($clearCache);

        static::deleted(function (self $model) use ($clearCache): void {
            $clearCache();

            $isImage = $model->type === SettingType::Image || $model->getRawOriginal('type') === SettingType::Image->value;
            $path = $model->value;

            if ($isImage && is_string($path) && $path !== '') {
                $paths = array_values(array_unique(array_filter([
                    $path,
                    ImageProcessingService::thumbnailPath($path),
                ])));
                DB::afterCommit(static function () use ($paths): void {
                    Storage::disk('public')->delete($paths);
                });
            }
        });
    }

    /**
     * Definición de casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'type' => SettingType::class,
        ];
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope para filtrar settings por grupo.
     *
     * @param  Builder<Setting>  $query
     * @param  string  $group  El grupo a filtrar
     * @return Builder<Setting>
     */
    public function scopeByGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group)->orderBy('order');
    }
}
