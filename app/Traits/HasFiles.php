<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\File;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * Trait polimórfico para asociar archivos gestionados (portada, galería, inline y adjuntos)
 * a cualquier modelo Eloquent mediante la tabla pivot `fileables`.
 */
trait HasFiles
{
    /**
     * Archivos vinculados polimórficamente con metadatos de rol y posición.
     *
     * @return MorphToMany<File, $this>
     */
    public function files(): MorphToMany
    {
        return $this->morphToMany(File::class, 'fileable', 'fileables')
            ->withPivot(['role', 'position', 'alt', 'caption'])
            ->withTimestamps()
            ->orderBy('fileables.position');
    }

    /**
     * Devuelve el archivo asignado como portada (rol `cover`), si existe.
     */
    public function coverFile(): ?File
    {
        if ($this->relationLoaded('files')) {
            /** @var File|null $cover */
            $cover = $this->files->first(static fn (File $file): bool => ($file->pivot?->getAttribute('role') ?? null) === 'cover');

            return $cover;
        }

        return $this->files()->wherePivot('role', 'cover')->first();
    }

    /**
     * Devuelve la colección ordenada de archivos de galería (rol `gallery`).
     *
     * @return Collection<int, File>
     */
    public function galleryFiles(): Collection
    {
        if ($this->relationLoaded('files')) {
            return $this->files
                ->filter(static fn (File $file): bool => ($file->pivot?->getAttribute('role') ?? null) === 'gallery')
                ->values();
        }

        return $this->files()->wherePivot('role', 'gallery')->get();
    }

    /**
     * Devuelve la colección de archivos referenciados dentro del cuerpo (rol `inline`).
     *
     * @return Collection<int, File>
     */
    public function inlineFiles(): Collection
    {
        if ($this->relationLoaded('files')) {
            return $this->files
                ->filter(static fn (File $file): bool => ($file->pivot?->getAttribute('role') ?? null) === 'inline')
                ->values();
        }

        return $this->files()->wherePivot('role', 'inline')->get();
    }

    /**
     * Sincroniza el archivo principal de portada (rol `cover`).
     */
    public function syncCoverFile(?int $fileId, ?string $alt = null): void
    {
        $this->files()->wherePivot('role', 'cover')->detach();

        if ($fileId !== null) {
            $this->files()->attach($fileId, [
                'role' => 'cover',
                'position' => 0,
                'alt' => $alt,
            ]);
        }

        $this->unsetRelation('files');
    }

    /**
     * Sincroniza las imágenes de galería (rol `gallery`) manteniendo orden y metadatos.
     *
     * @param  list<array{file_id: int, alt?: string|null, caption?: string|null, position?: int|null}>  $items
     */
    public function syncGalleryFiles(array $items): void
    {
        $this->files()->wherePivot('role', 'gallery')->detach();

        $seen = [];
        $index = 0;
        foreach ($items as $item) {
            $fileId = (int) $item['file_id'];
            if (in_array($fileId, $seen, true)) {
                continue;
            }
            $seen[] = $fileId;

            $this->files()->attach($fileId, [
                'role' => 'gallery',
                'position' => isset($item['position']) ? (int) $item['position'] : $index,
                'alt' => $item['alt'] ?? null,
                'caption' => $item['caption'] ?? null,
            ]);
            $index++;
        }

        $this->unsetRelation('files');
    }

    /**
     * Sincroniza los archivos referenciados en el cuerpo Markdown (rol `inline`).
     *
     * @param  list<int>  $fileIds
     */
    public function syncInlineFiles(array $fileIds): void
    {
        $this->files()->wherePivot('role', 'inline')->detach();

        $uniqueIds = array_values(array_unique(array_map('intval', $fileIds)));
        foreach ($uniqueIds as $index => $fileId) {
            $this->files()->attach($fileId, [
                'role' => 'inline',
                'position' => $index,
            ]);
        }

        $this->unsetRelation('files');
    }
}
