<?php

declare(strict_types=1);

namespace App\Services;

use App\Filament\Components\ImageCropField;
use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

/**
 * Servicio centralizado para validar MIME real, corregir orientación EXIF físicamente,
 * escalar, eliminar metadatos EXIF/GPS/ICC y recodificar imágenes a formato WebP.
 */
class ImageProcessingService
{
    public const MAX_DIMENSION = 2560;

    public const THUMB_WIDTH = 800;

    public const WEBP_QUALITY = 85;

    public const THUMB_WEBP_QUALITY = 82;

    /**
     * Calcula la ruta esperada de la miniatura WebP a partir de la ruta principal.
     */
    public static function thumbnailPath(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        $dotPos = strrpos($path, '.');
        if ($dotPos === false) {
            return null;
        }

        return substr($path, 0, $dotPos).'-thumb.webp';
    }

    /**
     * Valida y procesa un archivo temporal de Livewire/Filament y lo guarda como WebP limpio.
     */
    public function storeUploadedFile(
        TemporaryUploadedFile $file,
        string $disk,
        string $directory,
        string $visibility = 'public',
        bool $generateThumbnail = true,
    ): string {
        $realPath = $file->getRealPath();

        if ($realPath !== '' && is_file($realPath)) {
            return $this->processAndStoreFromPath(
                sourcePath: $realPath,
                disk: $disk,
                directory: $directory,
                visibility: $visibility,
                generateThumbnail: $generateThumbnail,
            );
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'img_proc_');
        if ($tempPath === false) {
            throw new RuntimeException('Unable to allocate temporary file for image processing.');
        }

        try {
            file_put_contents($tempPath, $file->get());

            return $this->processAndStoreFromPath(
                sourcePath: $tempPath,
                disk: $disk,
                directory: $directory,
                visibility: $visibility,
                generateThumbnail: $generateThumbnail,
            );
        } finally {
            @unlink($tempPath);
        }
    }

    /**
     * Procesa una imagen desde disco local: verifica MIME con finfo, orienta físicamente,
     * escala a máximo 2560px, elimina EXIF/GPS/ICC y guarda en WebP (más miniatura opcional).
     */
    public function processAndStoreFromPath(
        string $sourcePath,
        string $disk,
        string $directory,
        string $visibility = 'public',
        bool $generateThumbnail = true,
    ): string {
        if (! is_file($sourcePath)) {
            throw new InvalidArgumentException('Image source file does not exist.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($sourcePath);

        if (! is_string($detectedMime) || ! in_array($detectedMime, ImageCropField::ACCEPTED_MIME_TYPES, true)) {
            throw new InvalidArgumentException('Unsupported or unsafe image MIME type.');
        }

        $dimensions = @getimagesize($sourcePath);
        if (is_array($dimensions) && File::exceedsPixelLimit((int) $dimensions[0], (int) $dimensions[1])) {
            throw new InvalidArgumentException('Image dimensions exceed maximum safe pixel limits.');
        }

        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decodePath($sourcePath);

        // 1. Aplicar rotación física según etiqueta EXIF antes de eliminar metadatos
        $image->orient();

        // 2. Redimensionar proporcionalmente sin ampliar imágenes más pequeñas
        $image->scaleDown(width: self::MAX_DIMENSION, height: self::MAX_DIMENSION);

        // 3. Codificar a WebP eliminando todos los bloques EXIF, GPS, XMP y perfiles ICC
        $webpBinary = (string) $image->encode(new WebpEncoder(quality: self::WEBP_QUALITY, strip: true));

        $cleanDirectory = trim($directory, '/');
        $targetPath = ($cleanDirectory !== '' ? $cleanDirectory.'/' : '').strtolower((string) Str::ulid()).'.webp';

        $storage = Storage::disk($disk);
        $storage->put($targetPath, $webpBinary, [
            'visibility' => $visibility,
            'mimetype' => 'image/webp',
        ]);

        // 4. Generar miniatura WebP para tarjetas de listados cuando el original supera el umbral
        if ($generateThumbnail && $image->width() > self::THUMB_WIDTH) {
            $thumbImage = clone $image;
            $thumbImage->scaleDown(width: self::THUMB_WIDTH);
            $thumbBinary = (string) $thumbImage->encode(new WebpEncoder(quality: self::THUMB_WEBP_QUALITY, strip: true));
            $thumbPath = self::thumbnailPath($targetPath);

            if ($thumbPath !== null) {
                $storage->put($thumbPath, $thumbBinary, [
                    'visibility' => $visibility,
                    'mimetype' => 'image/webp',
                ]);
            }
        }

        return $targetPath;
    }
}
