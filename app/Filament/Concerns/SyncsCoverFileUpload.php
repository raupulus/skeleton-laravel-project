<?php

declare(strict_types=1);

namespace App\Filament\Concerns;

use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

/**
 * Trait para Pages CreateRecord/EditRecord de Filament que gestionan su portada
 * como registro polimórfico `File` mediante `ImageCropField::makeFileRecord16x9()`.
 */
trait SyncsCoverFileUpload
{
    protected ?int $pendingCoverFileId = null;

    protected bool $shouldSyncCoverFile = false;

    protected bool $hadInitialCoverFile = false;

    /**
     * Precarga el ID de la portada actual (`role = 'cover'`) en el formulario de edición.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function fillCoverFileIntoFormData(array $data, Model $record): array
    {
        $coverId = method_exists($record, 'coverFile') ? $record->coverFile()?->id : null;
        $this->hadInitialCoverFile = $coverId !== null;
        $data['cover_file_id'] = $coverId;

        return $data;
    }

    /**
     * Extrae `cover_file_id` antes de persistir el modelo: si llega un `UploadedFile`,
     * lo procesa y guarda en `files` vía `FileStorageService`; si queda vacío, prepara desvinculación.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function extractCoverFileFromFormData(array $data, string $module = 'content'): array
    {
        $this->pendingCoverFileId = null;
        $this->shouldSyncCoverFile = false;

        if (! array_key_exists('cover_file_id', $data)) {
            return $data;
        }

        $value = $data['cover_file_id'];
        unset($data['cover_file_id']);

        if (is_array($value)) {
            $value = reset($value) ?: null;
        }

        $this->shouldSyncCoverFile = true;

        if ($value === null) {
            $this->pendingCoverFileId = null;

            // Solo limpia la columna legacy y desvincula File si existía una portada polimórfica previa.
            if ($this->hadInitialCoverFile) {
                $data['image'] = null;
            } else {
                $this->shouldSyncCoverFile = false;
            }

            return $data;
        }

        if ($value instanceof UploadedFile) {
            $owner = auth()->user();
            $file = app(FileStorageService::class)->storeUploadedFile(
                uploadedFile: $value,
                module: $module,
                isPrivate: false,
                owner: $owner instanceof User ? $owner : null,
            );
            $this->pendingCoverFileId = $file->id;
            $data['image'] = null;

            return $data;
        }

        if (is_int($value) || (is_string($value) && ctype_digit($value))) {
            $this->pendingCoverFileId = (int) $value;

            return $data;
        }

        $this->pendingCoverFileId = null;
        if ($this->hadInitialCoverFile) {
            $data['image'] = null;
        } else {
            $this->shouldSyncCoverFile = false;
        }

        return $data;
    }

    /**
     * Sincroniza la portada pendiente sobre la relación polimórfica `HasFiles`.
     */
    protected function syncPendingCoverFile(Model $record): void
    {
        if (! $this->shouldSyncCoverFile || ! method_exists($record, 'syncCoverFile')) {
            return;
        }

        $alt = method_exists($record, 'getTranslation')
            ? ($record->getTranslation('title', (string) config('locales.default', 'es'), false) ?: null)
            : null;

        $record->syncCoverFile(
            $this->pendingCoverFileId,
            is_string($alt) ? $alt : null,
        );

        $this->pendingCoverFileId = null;
        $this->shouldSyncCoverFile = false;
    }
}
