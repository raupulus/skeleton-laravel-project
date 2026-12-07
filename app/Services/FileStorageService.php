<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\File;
use App\Models\FileThumbnail;
use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Servicio centralizado para almacenar, actualizar y reemplazar archivos gestionados en `files`,
 * validar MIME reales seguros, convertir imágenes a WebP sin EXIF/GPS y generar miniaturas.
 */
class FileStorageService
{
    /**
     * Valida y almacena un archivo subido en disco, creando su registro en BD
     * y las miniaturas automáticas cuando se trata de una imagen convertible.
     *
     * @throws InvalidArgumentException Si el archivo no existe, supera el tamaño máximo o su MIME no es seguro.
     */
    public function storeUploadedFile(
        UploadedFile $uploadedFile,
        string $module = 'content',
        ?string $directory = null,
        bool $isPrivate = false,
        ?User $owner = null,
        ?string $alt = null,
        ?string $title = null,
        bool $generateThumbnails = true,
    ): File {
        return $this->storeOrReuseUploadedFile(
            uploadedFile: $uploadedFile,
            module: $module,
            directory: $directory,
            isPrivate: $isPrivate,
            owner: $owner,
            alt: $alt,
            title: $title,
            generateThumbnails: $generateThumbnails,
            deduplicate: false,
        )['file'];
    }

    /**
     * Almacena un archivo o reutiliza uno existente con el mismo SHA-256 en el módulo/privacidad indicado.
     *
     * @return array{file: File, reused: bool}
     *
     * @throws InvalidArgumentException Si el archivo no existe, supera el tamaño máximo o su MIME no es seguro.
     */
    public function storeOrReuseUploadedFile(
        UploadedFile $uploadedFile,
        string $module = 'content',
        ?string $directory = null,
        bool $isPrivate = false,
        ?User $owner = null,
        ?string $alt = null,
        ?string $title = null,
        bool $generateThumbnails = true,
        bool $deduplicate = false,
    ): array {
        $realPath = $uploadedFile->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new InvalidArgumentException('Uploaded file source does not exist on disk.');
        }

        $fileSize = @filesize($realPath);
        if ($fileSize === false || $fileSize > File::MAX_FILE_SIZE) {
            throw new InvalidArgumentException('Uploaded file exceeds maximum allowed size.');
        }

        $detectedMime = $this->detectMimeType($realPath);
        if (! in_array($detectedMime, File::SAFE_MIMES, true)) {
            throw new InvalidArgumentException('Unsupported or unsafe file MIME type.');
        }

        if (in_array($detectedMime, File::IMAGICK_ONLY_MIMES, true) && ! File::canReadWithImagick($detectedMime)) {
            throw new InvalidArgumentException('Server lacks Imagick support for HEIC/AVIF image format.');
        }

        $cleanModule = $this->sanitizeModule($module);
        $disk = $isPrivate ? 'local' : 'public';
        $relativeDir = $this->resolveDirectory($cleanModule, $directory);
        $ulid = strtolower((string) Str::ulid());
        $originalName = $this->sanitizeOriginalName($uploadedFile->getClientOriginalName());

        if (File::canConvertToWebp($detectedMime)) {
            return $this->storeConvertibleImage(
                sourcePath: $realPath,
                detectedMime: $detectedMime,
                disk: $disk,
                module: $cleanModule,
                relativeDir: $relativeDir,
                ulid: $ulid,
                originalName: $originalName,
                isPrivate: $isPrivate,
                owner: $owner,
                alt: $alt,
                title: $title,
                generateThumbnails: $generateThumbnails,
                deduplicate: $deduplicate,
            );
        }

        return $this->storeBinaryFile(
            sourcePath: $realPath,
            detectedMime: $detectedMime,
            originalExtension: $this->sanitizeExtension($uploadedFile->getClientOriginalExtension(), $detectedMime),
            disk: $disk,
            module: $cleanModule,
            relativeDir: $relativeDir,
            ulid: $ulid,
            originalName: $originalName,
            isPrivate: $isPrivate,
            owner: $owner,
            alt: $alt,
            title: $title,
            deduplicate: $deduplicate,
        );
    }

    /**
     * Actualiza los textos descriptivos (`alt` y `title`) del archivo sin tocar el binario en disco.
     * Permite limpiar explícitamente valores con `null` cuando `updateAlt`/`updateTitle` son verdaderos.
     */
    public function updateMetadata(
        File $file,
        ?string $alt = null,
        ?string $title = null,
        bool $updateAlt = false,
        bool $updateTitle = false,
    ): File {
        $updates = [];

        if ($updateAlt || $alt !== null) {
            $updates['alt'] = $alt !== null ? $this->sanitizeText($alt) : null;
        }

        if ($updateTitle || $title !== null) {
            $updates['title'] = $title !== null ? $this->sanitizeText($title) : null;
        }

        if ($updates !== []) {
            $file->update($updates);
        }

        return $file->loadMissing('thumbnails');
    }

    /**
     * Sustituye los píxeles de una imagen existente manteniendo exactamente su mismo `File::id`
     * y regenerando sus miniaturas in-place de forma atómica frente a fallos SQL o de almacenamiento.
     *
     * @throws InvalidArgumentException Si el registro no es imagen o el nuevo archivo es inválido.
     */
    public function replaceImage(File $file, UploadedFile $uploadedFile): File
    {
        if (! $file->isResizableImage()) {
            throw new InvalidArgumentException('Target file record is not a replaceable image.');
        }

        $realPath = $uploadedFile->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            throw new InvalidArgumentException('Uploaded replacement file does not exist on disk.');
        }

        $fileSize = @filesize($realPath);
        if ($fileSize === false || $fileSize > File::MAX_FILE_SIZE) {
            throw new InvalidArgumentException('Replacement file exceeds maximum allowed size.');
        }

        $detectedMime = $this->detectMimeType($realPath);
        if (! File::canConvertToWebp($detectedMime)) {
            throw new InvalidArgumentException('Replacement file must be a convertible image.');
        }

        $image = $this->decodeImage($realPath, $detectedMime);
        $image->scaleDown(width: File::MAX_IMAGE_WIDTH, height: File::MAX_IMAGE_HEIGHT);
        File::stripMetadata($image);

        $webpBinary = (string) $image->encode(new WebpEncoder(quality: File::WEBP_QUALITY, strip: true));
        $baseName = pathinfo($file->name, PATHINFO_FILENAME) ?: strtolower((string) Str::ulid());
        $newName = $baseName.'.webp';
        $relativeDir = trim($file->path, '/');
        $targetRelPath = $relativeDir !== '' ? $relativeDir.'/'.$newName : $newName;
        $oldRelPath = $file->relativePath();
        $visibility = $file->is_private ? 'private' : 'public';

        $storage = Storage::disk($file->disk);
        $previousBinary = ($oldRelPath !== '' && $storage->exists($oldRelPath)) ? $storage->get($oldRelPath) : null;
        $previousVisibility = $file->is_private ? 'private' : 'public';
        $previousMimeType = $file->mime_type;
        $originalName = $this->sanitizeOriginalName($uploadedFile->getClientOriginalName());

        /** @var array<string, array{binary: string, visibility: string, mimetype: string}> $overwrittenThumbBackups */
        $overwrittenThumbBackups = [];
        /** @var list<string> $createdThumbPaths */
        $createdThumbPaths = [];

        try {
            if (! $storage->put($targetRelPath, $webpBinary, ['visibility' => $visibility, 'mimetype' => 'image/webp'])) {
                throw new RuntimeException('Unable to write replacement image to storage.');
            }

            return DB::transaction(function () use (
                $file,
                $image,
                $newName,
                $originalName,
                $webpBinary,
                $relativeDir,
                $visibility,
                $storage,
                $oldRelPath,
                $targetRelPath,
                &$overwrittenThumbBackups,
                &$createdThumbPaths,
            ): File {
                $file->update([
                    'name' => $newName,
                    'original_name' => $originalName ?? $file->original_name,
                    'mime_type' => 'image/webp',
                    'extension' => 'webp',
                    'sha256' => hash('sha256', $webpBinary),
                    'size' => strlen($webpBinary),
                    'width' => $image->width(),
                    'height' => $image->height(),
                ]);

                $obsoletePaths = $this->regenerateThumbnailsInPlace(
                    file: $file,
                    image: $image,
                    relativeDir: $relativeDir,
                    fileName: $newName,
                    visibility: $visibility,
                    storage: $storage,
                    overwrittenThumbBackups: $overwrittenThumbBackups,
                    createdThumbPaths: $createdThumbPaths,
                );

                if ($oldRelPath !== '' && $oldRelPath !== $targetRelPath) {
                    $obsoletePaths[] = $oldRelPath;
                }

                if ($obsoletePaths !== []) {
                    $diskName = $file->disk;
                    DB::afterCommit(static function () use ($diskName, $obsoletePaths): void {
                        Storage::disk($diskName)->delete(array_values(array_unique($obsoletePaths)));
                    });
                }

                return $file->refresh()->load('thumbnails');
            });
        } catch (\Throwable $e) {
            if ($oldRelPath === $targetRelPath && is_string($previousBinary)) {
                $storage->put($oldRelPath, $previousBinary, ['visibility' => $previousVisibility, 'mimetype' => $previousMimeType]);
            } elseif ($oldRelPath !== $targetRelPath && $storage->exists($targetRelPath)) {
                $storage->delete($targetRelPath);
            }

            foreach ($overwrittenThumbBackups as $thumbPath => $backup) {
                $storage->put($thumbPath, $backup['binary'], [
                    'visibility' => $backup['visibility'],
                    'mimetype' => $backup['mimetype'],
                ]);
            }

            if ($createdThumbPaths !== []) {
                $storage->delete(array_values(array_unique($createdThumbPaths)));
            }

            throw $e;
        }
    }

    /**
     * Resuelve o genera bajo demanda una variante redimensionada de una imagen
     * acotada al catálogo cerrado File::THUMBNAIL_WIDTHS y cacheada en disco.
     *
     * @return array{disk: string, path: string, mime: string}|null
     */
    public function resolveOrGenerateResizedPath(File $file, int $requestedWidth): ?array
    {
        if (! $file->isResizableImage()) {
            return null;
        }

        $resolvedWidth = $this->resolveAllowedWidth($requestedWidth);
        if ($resolvedWidth === null) {
            return null;
        }

        $key = array_search($resolvedWidth, File::THUMBNAIL_WIDTHS, true);
        if (! is_string($key)) {
            return null;
        }

        $thumbName = pathinfo($file->name, PATHINFO_FILENAME).'.webp';
        $thumbDir = trim($file->path, '/').'/'.$resolvedWidth;
        $thumbRelPath = $thumbDir.'/'.$thumbName;
        $storage = Storage::disk($file->disk);

        if ($storage->exists($thumbRelPath)) {
            return [
                'disk' => $file->disk,
                'path' => $thumbRelPath,
                'mime' => 'image/webp',
            ];
        }

        $sourceRelPath = $file->relativePath();
        if ($sourceRelPath === '' || ! $storage->exists($sourceRelPath)) {
            return null;
        }

        $sourceBinary = $storage->get($sourceRelPath);
        if (! is_string($sourceBinary)) {
            return null;
        }

        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decodeBinary($sourceBinary);

        if ($image->width() > $resolvedWidth) {
            $image->scaleDown(width: $resolvedWidth);
        }

        File::stripMetadata($image);
        $webpBinary = (string) $image->encode(new WebpEncoder(quality: File::THUMB_WEBP_QUALITY, strip: true));
        $storage->put($thumbRelPath, $webpBinary, [
            'visibility' => $file->is_private ? 'private' : 'public',
            'mimetype' => 'image/webp',
        ]);

        FileThumbnail::query()->updateOrCreate(
            ['file_id' => $file->id, 'key' => $key],
            [
                'disk' => $file->disk,
                'module' => $file->module,
                'path' => $thumbDir,
                'name' => $thumbName,
                'mime_type' => 'image/webp',
                'width' => $image->width(),
                'height' => $image->height(),
                'size' => strlen($webpBinary),
            ]
        );

        return [
            'disk' => $file->disk,
            'path' => $thumbRelPath,
            'mime' => 'image/webp',
        ];
    }

    /**
     * Resuelve el ancho solicitado al mayor tamaño permitido que no lo supere.
     */
    public function resolveAllowedWidth(int $requestedWidth): ?int
    {
        if ($requestedWidth < 1) {
            return null;
        }

        $allowed = array_values(File::THUMBNAIL_WIDTHS);
        sort($allowed);

        if (in_array($requestedWidth, $allowed, true)) {
            return $requestedWidth;
        }

        $candidates = array_filter($allowed, static fn (int $width): bool => $width <= $requestedWidth);

        return $candidates !== [] ? max($candidates) : null;
    }

    /**
     * Decodifica una imagen desde disco soportando GD estándar y formatos HEIC/AVIF vía Imagick,
     * aplicando límites estrictos de píxeles, dimensiones y recursos contra decompression bombs.
     *
     * @throws InvalidArgumentException Si el binario supera los límites seguros, está corrupto o no puede decodificarse.
     */
    private function decodeImage(string $sourcePath, string $mime): ImageInterface
    {
        try {
            $manager = ImageManager::usingDriver(Driver::class);

            if (in_array($mime, File::IMAGICK_ONLY_MIMES, true)) {
                $imagick = new \Imagick;
                $this->configureImagickLimits($imagick);

                try {
                    $framePath = $sourcePath.'[0]';
                    $imagick->pingImage($framePath);
                    if (File::exceedsPixelLimit($imagick->getImageWidth(), $imagick->getImageHeight())) {
                        throw new InvalidArgumentException('Uploaded image dimensions exceed maximum safe pixel limits.');
                    }

                    $imagick->clear();
                    $imagick->readImage($framePath);
                    $imagick->autoOrient();
                    $imagick->setImageFormat('png');
                    $pngBlob = $imagick->getImageBlob();
                } finally {
                    $imagick->clear();
                    $imagick->destroy();
                }

                return $manager->decodeBinary($pngBlob);
            }

            $dimensions = @getimagesize($sourcePath);
            if (is_array($dimensions) && File::exceedsPixelLimit((int) $dimensions[0], (int) $dimensions[1])) {
                throw new InvalidArgumentException('Uploaded image dimensions exceed maximum safe pixel limits.');
            }

            $image = $manager->decodePath($sourcePath);
            $image->orient();

            return $image;
        } catch (InvalidArgumentException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Uploaded file could not be decoded as a valid image.', 0, $e);
        }
    }

    /**
     * Limita memoria, mapa, disco, dimensiones y tiempo en Imagick contra decompression bombs.
     */
    private function configureImagickLimits(\Imagick $imagick): void
    {
        $limits = [
            'RESOURCETYPE_MEMORY' => 256 * 1024 * 1024,
            'RESOURCETYPE_MAP' => 512 * 1024 * 1024,
            'RESOURCETYPE_DISK' => 512 * 1024 * 1024,
            'RESOURCETYPE_TIME' => 15,
            'RESOURCETYPE_WIDTH' => File::MAX_SOURCE_DIMENSION,
            'RESOURCETYPE_HEIGHT' => File::MAX_SOURCE_DIMENSION,
        ];

        foreach ($limits as $constantName => $limitValue) {
            $fullConstant = \Imagick::class.'::'.$constantName;
            if (defined($fullConstant)) {
                /** @var int $resourceType */
                $resourceType = constant($fullConstant);
                $imagick->setResourceLimit($resourceType, $limitValue);
            }
        }
    }

    /**
     * Procesa una imagen convertible: orienta EXIF, escala a máximo 1080p, limpia metadatos,
     * codifica a WebP y genera las miniaturas solicitadas (o reutiliza por SHA-256 si aplica).
     *
     * @return array{file: File, reused: bool}
     */
    private function storeConvertibleImage(
        string $sourcePath,
        string $detectedMime,
        string $disk,
        string $module,
        string $relativeDir,
        string $ulid,
        ?string $originalName,
        bool $isPrivate,
        ?User $owner,
        ?string $alt,
        ?string $title,
        bool $generateThumbnails,
        bool $deduplicate = false,
    ): array {
        $image = $this->decodeImage($sourcePath, $detectedMime);
        $image->scaleDown(width: File::MAX_IMAGE_WIDTH, height: File::MAX_IMAGE_HEIGHT);
        File::stripMetadata($image);

        $webpBinary = (string) $image->encode(new WebpEncoder(quality: File::WEBP_QUALITY, strip: true));
        $sha256 = hash('sha256', $webpBinary);

        if ($deduplicate) {
            $reused = $this->findReusableDuplicate($sha256, $module, $isPrivate, $owner);
            if ($reused !== null) {
                return ['file' => $reused, 'reused' => true];
            }
        }

        $fileName = $ulid.'.webp';
        $targetPath = $relativeDir.'/'.$fileName;
        $visibility = $isPrivate ? 'private' : 'public';

        $storage = Storage::disk($disk);
        $writtenPaths = [];

        if (! $storage->put($targetPath, $webpBinary, ['visibility' => $visibility, 'mimetype' => 'image/webp'])) {
            throw new RuntimeException('Unable to write processed image file to storage.');
        }
        $writtenPaths[] = $targetPath;

        $thumbnailRecords = [];
        if ($generateThumbnails) {
            $thumbnailRecords = $this->buildThumbnails(
                image: $image,
                disk: $disk,
                module: $module,
                relativeDir: $relativeDir,
                fileName: $fileName,
                visibility: $visibility,
                writtenPaths: $writtenPaths,
            );
        }

        try {
            $file = DB::transaction(function () use (
                $owner,
                $disk,
                $module,
                $relativeDir,
                $fileName,
                $originalName,
                $webpBinary,
                $sha256,
                $image,
                $alt,
                $title,
                $isPrivate,
                $thumbnailRecords,
            ): File {
                $file = File::query()->create([
                    'user_id' => $owner?->id,
                    'disk' => $disk,
                    'module' => $module,
                    'path' => $relativeDir,
                    'name' => $fileName,
                    'original_name' => $originalName,
                    'mime_type' => 'image/webp',
                    'extension' => 'webp',
                    'sha256' => $sha256,
                    'size' => strlen($webpBinary),
                    'width' => $image->width(),
                    'height' => $image->height(),
                    'alt' => $alt !== null ? $this->sanitizeText($alt) : $originalName,
                    'title' => $title !== null ? $this->sanitizeText($title) : $originalName,
                    'is_private' => $isPrivate,
                ]);

                foreach ($thumbnailRecords as $record) {
                    $file->thumbnails()->create($record);
                }

                return $file->load('thumbnails');
            });

            return ['file' => $file, 'reused' => false];
        } catch (\Throwable $e) {
            $storage->delete($writtenPaths);
            throw $e;
        }
    }

    /**
     * Almacena archivos binarios no convertibles (GIF animado, PDF) validando sus dimensiones si es GIF.
     *
     * @return array{file: File, reused: bool}
     */
    private function storeBinaryFile(
        string $sourcePath,
        string $detectedMime,
        string $originalExtension,
        string $disk,
        string $module,
        string $relativeDir,
        string $ulid,
        ?string $originalName,
        bool $isPrivate,
        ?User $owner,
        ?string $alt,
        ?string $title,
        bool $deduplicate = false,
    ): array {
        $width = null;
        $height = null;
        if (str_starts_with($detectedMime, 'image/')) {
            $dimensions = @getimagesize($sourcePath);
            if (! is_array($dimensions)) {
                throw new InvalidArgumentException('Uploaded image dimensions could not be determined.');
            }

            $width = (int) $dimensions[0];
            $height = (int) $dimensions[1];

            if (File::exceedsPixelLimit($width, $height)) {
                throw new InvalidArgumentException('Uploaded image dimensions exceed maximum safe pixel limits.');
            }
        }

        $binary = file_get_contents($sourcePath);
        if (! is_string($binary)) {
            throw new RuntimeException('Unable to read uploaded source file.');
        }

        $sha256 = hash('sha256', $binary);

        if ($deduplicate) {
            $reused = $this->findReusableDuplicate($sha256, $module, $isPrivate, $owner);
            if ($reused !== null) {
                return ['file' => $reused, 'reused' => true];
            }
        }

        $fileName = $originalExtension !== '' ? $ulid.'.'.$originalExtension : $ulid;
        $targetPath = $relativeDir.'/'.$fileName;
        $visibility = $isPrivate ? 'private' : 'public';

        $storage = Storage::disk($disk);
        if (! $storage->put($targetPath, $binary, ['visibility' => $visibility, 'mimetype' => $detectedMime])) {
            throw new RuntimeException('Unable to write binary file to storage.');
        }

        try {
            $file = File::query()->create([
                'user_id' => $owner?->id,
                'disk' => $disk,
                'module' => $module,
                'path' => $relativeDir,
                'name' => $fileName,
                'original_name' => $originalName,
                'mime_type' => $detectedMime,
                'extension' => $originalExtension,
                'sha256' => $sha256,
                'size' => strlen($binary),
                'width' => $width,
                'height' => $height,
                'alt' => $alt !== null ? $this->sanitizeText($alt) : $originalName,
                'title' => $title !== null ? $this->sanitizeText($title) : $originalName,
                'is_private' => $isPrivate,
            ]);

            return ['file' => $file, 'reused' => false];
        } catch (\Throwable $e) {
            $storage->delete([$targetPath]);
            throw $e;
        }
    }

    /**
     * Busca un registro `File` existente con idéntico SHA-256 en el mismo módulo, privacidad y acceso permitido.
     */
    private function findReusableDuplicate(string $sha256, string $module, bool $isPrivate, ?User $actor): ?File
    {
        $candidates = File::query()
            ->with(['thumbnails', 'user:id,role'])
            ->where('sha256', $sha256)
            ->where('module', $module)
            ->where('is_private', $isPrivate)
            ->orderBy('id')
            ->get();

        foreach ($candidates as $candidate) {
            $relPath = $candidate->relativePath();
            if ($relPath === '' || ! Storage::disk($candidate->disk)->exists($relPath)) {
                continue;
            }

            if (! $candidate->is_private || ($actor !== null && $actor->can('view', $candidate))) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Regenera o elimina las miniaturas de un File preservando los IDs de fila existentes.
     * Respalda binarios sobrescritos y registra nuevas rutas para poder revertir en disco ante rollback.
     * Devuelve la lista de rutas obsoletas en disco para eliminarlas tras confirmar la transacción.
     *
     * @param  array<string, array{binary: string, visibility: string, mimetype: string}>  $overwrittenThumbBackups
     * @param  list<string>  $createdThumbPaths
     * @return list<string>
     */
    private function regenerateThumbnailsInPlace(
        File $file,
        ImageInterface $image,
        string $relativeDir,
        string $fileName,
        string $visibility,
        Filesystem $storage,
        array &$overwrittenThumbBackups,
        array &$createdThumbPaths,
    ): array {
        $existingByKey = $file->thumbnails()->get()->keyBy('key');
        $keptKeys = [];
        $obsoletePaths = [];

        foreach (File::THUMBNAIL_WIDTHS as $key => $targetWidth) {
            if ($image->width() <= $targetWidth && $key !== 'micro') {
                continue;
            }

            $thumbImage = clone $image;
            if ($thumbImage->width() > $targetWidth) {
                $thumbImage->scaleDown(width: $targetWidth);
            }

            File::stripMetadata($thumbImage);
            $thumbBinary = (string) $thumbImage->encode(new WebpEncoder(quality: File::THUMB_WEBP_QUALITY, strip: true));
            $thumbDir = ($relativeDir !== '' ? $relativeDir.'/' : '').$targetWidth;
            $thumbPath = $thumbDir.'/'.$fileName;

            /** @var FileThumbnail|null $existing */
            $existing = $existingByKey->get($key);

            if (! array_key_exists($thumbPath, $overwrittenThumbBackups) && ! in_array($thumbPath, $createdThumbPaths, true)) {
                if ($storage->exists($thumbPath)) {
                    $existingThumbBinary = $storage->get($thumbPath);
                    if (is_string($existingThumbBinary)) {
                        $overwrittenThumbBackups[$thumbPath] = [
                            'binary' => $existingThumbBinary,
                            'visibility' => $visibility,
                            'mimetype' => $existing !== null ? $existing->mime_type : 'image/webp',
                        ];
                    }
                } else {
                    $createdThumbPaths[] = $thumbPath;
                }
            }

            if (! $storage->put($thumbPath, $thumbBinary, ['visibility' => $visibility, 'mimetype' => 'image/webp'])) {
                throw new RuntimeException('Unable to write replacement thumbnail to storage.');
            }

            if ($existing !== null) {
                $oldThumbPath = $existing->relativePath();
                if ($oldThumbPath !== '' && $oldThumbPath !== $thumbPath) {
                    $obsoletePaths[] = $oldThumbPath;
                }

                $existing->update([
                    'disk' => $file->disk,
                    'module' => $file->module,
                    'path' => $thumbDir,
                    'name' => $fileName,
                    'mime_type' => 'image/webp',
                    'width' => $thumbImage->width(),
                    'height' => $thumbImage->height(),
                    'size' => strlen($thumbBinary),
                ]);
            } else {
                $file->thumbnails()->create([
                    'key' => $key,
                    'disk' => $file->disk,
                    'module' => $file->module,
                    'path' => $thumbDir,
                    'name' => $fileName,
                    'mime_type' => 'image/webp',
                    'width' => $thumbImage->width(),
                    'height' => $thumbImage->height(),
                    'size' => strlen($thumbBinary),
                ]);
            }

            $keptKeys[] = $key;
        }

        foreach ($existingByKey as $key => $obsoleteThumb) {
            /** @var FileThumbnail $obsoleteThumb */
            if (in_array($key, $keptKeys, true)) {
                continue;
            }

            $obsoletePath = $obsoleteThumb->relativePath();
            if ($obsoletePath !== '') {
                $obsoletePaths[] = $obsoletePath;
            }
            $obsoleteThumb->delete();
        }

        return $obsoletePaths;
    }

    /**
     * Genera en disco las miniaturas menores al ancho de la imagen original (sin ampliar).
     *
     * @param  list<string>  $writtenPaths
     * @return list<array<string, mixed>>
     */
    private function buildThumbnails(
        ImageInterface $image,
        string $disk,
        string $module,
        string $relativeDir,
        string $fileName,
        string $visibility,
        array &$writtenPaths,
    ): array {
        $storage = Storage::disk($disk);
        $records = [];

        foreach (File::THUMBNAIL_WIDTHS as $key => $targetWidth) {
            if ($image->width() <= $targetWidth && $key !== 'micro') {
                continue;
            }

            $thumbImage = clone $image;
            if ($thumbImage->width() > $targetWidth) {
                $thumbImage->scaleDown(width: $targetWidth);
            }

            File::stripMetadata($thumbImage);
            $thumbBinary = (string) $thumbImage->encode(new WebpEncoder(quality: File::THUMB_WEBP_QUALITY, strip: true));
            $thumbDir = $relativeDir.'/'.$targetWidth;
            $thumbPath = $thumbDir.'/'.$fileName;

            if (! $storage->put($thumbPath, $thumbBinary, ['visibility' => $visibility, 'mimetype' => 'image/webp'])) {
                throw new RuntimeException('Unable to write thumbnail file to storage.');
            }

            $writtenPaths[] = $thumbPath;
            $records[] = [
                'key' => $key,
                'disk' => $disk,
                'module' => $module,
                'path' => $thumbDir,
                'name' => $fileName,
                'mime_type' => 'image/webp',
                'width' => $thumbImage->width(),
                'height' => $thumbImage->height(),
                'size' => strlen($thumbBinary),
            ];
        }

        return $records;
    }

    /**
     * Detecta el MIME real del archivo mediante finfo sobre su contenido binario.
     */
    private function detectMimeType(string $path): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);

        return is_string($mime) ? $mime : 'application/octet-stream';
    }

    /**
     * Normaliza el nombre de módulo para usarlo de forma segura en rutas.
     */
    private function sanitizeModule(string $module): string
    {
        $normalized = strtolower(trim($module));
        $normalized = (string) preg_replace('/[^a-z0-9_-]/', '', $normalized);

        return $normalized !== '' ? $normalized : 'content';
    }

    /**
     * Resuelve el subdirectorio limpio dentro del disco bloqueando secuencias de traversal (`..`).
     */
    private function resolveDirectory(string $module, ?string $directory): string
    {
        if (is_string($directory) && trim($directory, "/\\ \t\n\r\0\x0B") !== '') {
            $segments = [];
            foreach (explode('/', str_replace(['\\', "\0"], ['/', ''], $directory)) as $segment) {
                $segment = trim($segment);
                if ($segment === '' || $segment === '.' || $segment === '..') {
                    continue;
                }

                $cleanSegment = (string) preg_replace('/[^a-zA-Z0-9_-]/', '', $segment);
                if ($cleanSegment !== '') {
                    $segments[] = $cleanSegment;
                }
            }

            if ($segments !== []) {
                return implode('/', $segments);
            }
        }

        return 'files/'.$module.'/'.now()->format('Y/m');
    }

    /**
     * Sanea el nombre original evitando barras o secuencias de escape de ruta.
     */
    private function sanitizeOriginalName(?string $name): ?string
    {
        if (! is_string($name) || trim($name) === '') {
            return null;
        }

        $base = basename($name);

        return mb_substr($base, 0, 255);
    }

    /**
     * Sanea texto de metadatos (`alt` / `title`) eliminando etiquetas HTML y colapsando espacios.
     */
    private function sanitizeText(string $text): string
    {
        $clean = trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));

        return mb_substr($clean, 0, 255);
    }

    /**
     * Sanea y deduce la extensión normalizada a partir de la extensión o MIME real.
     */
    private function sanitizeExtension(?string $extension, string $mime): string
    {
        $clean = strtolower((string) $extension);
        if (preg_match('/^[a-z0-9]{1,8}$/', $clean) === 1) {
            return $clean;
        }

        return match ($mime) {
            'image/gif' => 'gif',
            'application/pdf' => 'pdf',
            default => '',
        };
    }
}
