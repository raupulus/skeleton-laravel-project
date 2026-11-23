<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Recurso de imagen optimizado para consumo público, tarjetas sociales Open Graph
 * y listados de contenido con dimensiones reales, tipo MIME y las 5 miniaturas estables.
 *
 * @mixin File
 */
class SocialImageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url,
            'width' => $this->width,
            'height' => $this->height,
            'mime_type' => $this->mime_type,
            'alt' => $this->alt ?? $this->title ?? $this->original_name ?? $this->name,
            'thumbnails' => $this->thumbnailsMap(),
        ];
    }
}
