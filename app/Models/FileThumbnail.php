<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasGenericImages;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo para las miniaturas WebP generadas para los registros de File.
 *
 * @property int $id Identificador único de la miniatura
 * @property int $file_id ID del archivo padre
 * @property string $key Clave del tamaño (micro, small, medium, normal, large)
 * @property string $disk Disco de almacenamiento (public o local)
 * @property string $module Módulo funcional asociado
 * @property string $path Subdirectorio relativo en el disco
 * @property string $name Nombre del archivo de miniatura
 * @property string $mime_type Tipo MIME de la miniatura
 * @property int $width Ancho en píxeles
 * @property int $height Alto en píxeles
 * @property int $size Tamaño en bytes
 * @property Carbon|null $created_at Fecha de creación
 * @property Carbon|null $updated_at Fecha de modificación
 * @property-read string $url URL controlada para servir la miniatura
 * @property-read File|null $file Archivo padre
 */
class FileThumbnail extends Model
{
    use HasFactory, HasGenericImages;

    /** @var list<string> Campos asignables en masa */
    protected $fillable = [
        'file_id',
        'key',
        'disk',
        'module',
        'path',
        'name',
        'mime_type',
        'width',
        'height',
        'size',
    ];

    /**
     * Definición de casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_id' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'size' => 'integer',
        ];
    }

    /**
     * Archivo original del que procede esta miniatura.
     *
     * @return BelongsTo<File, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    /**
     * Devuelve la URL controlada para servir esta miniatura.
     *
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => route('file.thumbnail.get', [
            'module' => $this->module,
            'id' => $this->id,
            'slug' => $this->name,
        ]));
    }

    /**
     * Devuelve la ruta relativa dentro del disco de almacenamiento.
     */
    public function relativePath(): string
    {
        $dir = trim((string) $this->path, '/');
        $name = ltrim((string) $this->name, '/');

        if ($name === '') {
            return '';
        }

        return $dir !== '' ? $dir.'/'.$name : $name;
    }
}
