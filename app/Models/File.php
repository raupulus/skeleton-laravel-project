<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasGenericImages;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Modelo para archivos e imágenes gestionados por la plataforma.
 * Soporta almacenamiento en disco público o privado, miniaturas automáticas y limpieza en disco al eliminar.
 *
 * @property int $id Identificador único del archivo
 * @property int|null $user_id ID del propietario o usuario que subió el archivo
 * @property string $disk Disco de almacenamiento (public o local)
 * @property string $module Módulo funcional asociado
 * @property string $path Subdirectorio relativo en el disco
 * @property string $name Nombre interno único del archivo
 * @property string|null $original_name Nombre original del archivo subido
 * @property string $mime_type Tipo MIME real del archivo
 * @property string $extension Extensión del archivo
 * @property string|null $sha256 Hash SHA-256 del contenido binario
 * @property int $size Tamaño del archivo en bytes
 * @property int|null $width Ancho en píxeles (si es imagen)
 * @property int|null $height Alto en píxeles (si es imagen)
 * @property string|null $alt Texto alternativo accesible
 * @property string|null $title Título descriptivo
 * @property bool $is_private Si el acceso está restringido al propietario o administradores
 * @property Carbon|null $created_at Fecha de creación
 * @property Carbon|null $updated_at Fecha de modificación
 * @property-read string $url URL controlada para servir el archivo
 * @property-read string $download_url URL controlada para descargar el archivo
 * @property-read User|null $user Usuario propietario
 * @property-read Collection<int, FileThumbnail> $thumbnails Miniaturas generadas
 */
class File extends Model
{
    use HasFactory, HasGenericImages;

    /**
     * Anchos cerrados de miniaturas pre-generadas y redimensionado bajo demanda.
     *
     * @var array<string, int>
     */
    public const THUMBNAIL_WIDTHS = [
        'micro' => 50,
        'small' => 160,
        'medium' => 320,
        'normal' => 640,
        'large' => 1280,
    ];

    /**
     * Tipos MIME reales permitidos al subir archivos mediante FileStorageService.
     * Bloquea SVG, HTML y scripts para evitar Stored XSS.
     *
     * @var list<string>
     */
    public const SAFE_MIMES = [
        'image/jpeg',
        'image/pjpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/bmp',
        'image/x-ms-bmp',
        'image/x-windows-bmp',
        'application/pdf',
    ];

    /**
     * Tipos MIME de imagen convertibles automáticamente a WebP sin perder animación.
     *
     * @var list<string>
     */
    public const WEBP_CONVERTIBLE_MIMES = [
        'image/jpeg',
        'image/pjpeg',
        'image/png',
        'image/webp',
        'image/bmp',
        'image/x-ms-bmp',
        'image/x-windows-bmp',
    ];

    /**
     * Tipos MIME seguros para mostrarse en línea en el navegador.
     *
     * @var list<string>
     */
    public const INLINE_MIMES = [
        'image/jpeg',
        'image/pjpeg',
        'image/png',
        'image/webp',
        'image/gif',
        'application/pdf',
    ];

    /** Tamaño máximo permitido por archivo (20 MB). */
    public const MAX_FILE_SIZE = 20 * 1024 * 1024;

    /** Dimensiones máximas del archivo maestro (1080p). */
    public const MAX_IMAGE_WIDTH = 1920;

    public const MAX_IMAGE_HEIGHT = 1080;

    /** Calidad WebP del original y de las miniaturas. */
    public const WEBP_QUALITY = 85;

    public const THUMB_WEBP_QUALITY = 85;

    /**
     * Rutas pendientes de limpieza física en disco agrupadas por ID de File.
     *
     * @var array<int, array<string, list<string>>>
     */
    private static array $pendingDiskDeletions = [];

    /** @var list<string> Campos asignables en masa */
    protected $fillable = [
        'user_id',
        'disk',
        'module',
        'path',
        'name',
        'original_name',
        'mime_type',
        'extension',
        'sha256',
        'size',
        'width',
        'height',
        'alt',
        'title',
        'is_private',
    ];

    /**
     * Eventos del ciclo de vida para eliminar archivos físicos y miniaturas tras confirmar en BD.
     */
    protected static function booted(): void
    {
        static::deleting(function (self $file): void {
            $deletionsByDisk = [];

            $mainPath = $file->relativePath();
            if ($mainPath !== '') {
                $deletionsByDisk[$file->disk][] = $mainPath;
            }

            foreach ($file->thumbnails()->get() as $thumbnail) {
                /** @var FileThumbnail $thumbnail */
                $thumbPath = $thumbnail->relativePath();
                if ($thumbPath !== '') {
                    $deletionsByDisk[$thumbnail->disk][] = $thumbPath;
                }
            }

            self::$pendingDiskDeletions[$file->id] = $deletionsByDisk;
        });

        static::deleted(function (self $file): void {
            $deletionsByDisk = self::$pendingDiskDeletions[$file->id] ?? [];
            unset(self::$pendingDiskDeletions[$file->id]);

            if ($deletionsByDisk === []) {
                return;
            }

            DB::afterCommit(static function () use ($deletionsByDisk): void {
                foreach ($deletionsByDisk as $disk => $paths) {
                    $uniquePaths = array_values(array_unique($paths));
                    if ($uniquePaths !== []) {
                        Storage::disk($disk)->delete($uniquePaths);
                    }
                }
            });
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
            'user_id' => 'integer',
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'is_private' => 'boolean',
        ];
    }

    // =========================================================
    // RELACIONES
    // =========================================================

    /**
     * Usuario propietario o autor de la subida.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Miniaturas asociadas al archivo.
     *
     * @return HasMany<FileThumbnail, $this>
     */
    public function thumbnails(): HasMany
    {
        return $this->hasMany(FileThumbnail::class);
    }

    // =========================================================
    // ACCESSORS Y HELPERS
    // =========================================================

    /**
     * Devuelve la URL pública o controlada para visualizar el archivo.
     *
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => route('file.get', [
            'module' => $this->module,
            'id' => $this->id,
            'slug' => $this->name,
        ]));
    }

    /**
     * Devuelve la URL controlada para descargar el archivo con su nombre original.
     *
     * @return Attribute<string, never>
     */
    protected function downloadUrl(): Attribute
    {
        return Attribute::get(fn (): string => route('file.download', [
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

    /**
     * Indica si el archivo corresponde a una imagen soportada.
     */
    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    /**
     * Indica si el archivo es una imagen que se puede redimensionar con Intervention Image.
     */
    public function isResizableImage(): bool
    {
        return in_array($this->mime_type, self::WEBP_CONVERTIBLE_MIMES, true);
    }

    /**
     * Devuelve la URL de la miniatura solicitada o la URL principal como respaldo.
     */
    public function thumbnailUrl(string $key = 'normal'): string
    {
        if ($this->relationLoaded('thumbnails')) {
            /** @var FileThumbnail|null $thumb */
            $thumb = $this->thumbnails->firstWhere('key', $key);
            if ($thumb !== null) {
                return $thumb->url;
            }
        }

        return $this->url;
    }

    /**
     * Devuelve un mapa clave => URL de las miniaturas cargadas o disponibles.
     *
     * @return array<string, string>
     */
    public function thumbnailsMap(): array
    {
        if (! $this->relationLoaded('thumbnails')) {
            return [];
        }

        $map = [];
        foreach ($this->thumbnails as $thumbnail) {
            /** @var FileThumbnail $thumbnail */
            $map[$thumbnail->key] = $thumbnail->url;
        }

        return $map;
    }

    /**
     * Cabeceras Cache-Control estándar al servir archivos o miniaturas.
     *
     * @return array<string, string>
     */
    public static function cacheHeaders(bool $private): array
    {
        return [
            'Cache-Control' => ($private ? 'private' : 'public').', max-age=300, must-revalidate',
        ];
    }
}
