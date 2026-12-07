<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource para el modelo Category.
 * Expone únicamente atributos públicos y oculta metadatos internos (deleted_at, pivot).
 *
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
    public function __construct(
        mixed $resource,
        private readonly ?string $requestedLocale = null,
    ) {
        parent::__construct($resource);
    }

    /**
     * Transforma el recurso en un array para la respuesta JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $pivot = $this->resource->relationLoaded('pivot') ? $this->resource->getRelation('pivot') : null;
        $targetLocale = $this->requestedLocale ?? app()->getLocale();

        return [
            'id' => $this->id,
            'parent_id' => $this->whenHas('parent_id'),
            'slug' => $this->slug,
            'name' => $this->getTranslation('name', $targetLocale, true),
            'description' => $this->whenHas(
                'description',
                fn (): mixed => $this->getTranslation('description', $targetLocale, true),
            ),
            'image' => $this->whenHas('image'),
            'image_url' => $this->whenHas('image', fn (): ?string => $this->image_url),
            'order' => $this->whenHas('order'),
            'is_primary' => $this->when(
                $pivot !== null,
                static fn () => (bool) $pivot->getAttribute('is_primary')
            ),
            'position' => $this->when(
                $pivot !== null,
                static fn () => (int) $pivot->getAttribute('position')
            ),
        ];
    }
}
