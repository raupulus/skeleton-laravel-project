<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para el modelo File con URLs controladas y mapa de miniaturas.
 *
 * @mixin File
 */
class FileResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $pivot = $this->resource->relationLoaded('pivot') ? $this->resource->getRelation('pivot') : null;

        return [
            'id' => $this->id,
            'module' => $this->module,
            'name' => $this->name,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'is_image' => $this->isImage(),
            'extension' => $this->extension,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
            'alt' => $pivot?->getAttribute('alt') ?? $this->alt,
            'caption' => $this->when(
                $pivot !== null,
                static fn () => $pivot->getAttribute('caption')
            ),
            'position' => $this->when(
                $pivot !== null,
                static fn () => (int) $pivot->getAttribute('position')
            ),
            'title' => $this->title,
            'is_private' => $this->is_private,
            'url' => $this->url,
            'download_url' => $this->download_url,
            'thumbnails' => $this->thumbnailsMap(),
            'created_at' => $this->created_at,
        ];
    }
}
