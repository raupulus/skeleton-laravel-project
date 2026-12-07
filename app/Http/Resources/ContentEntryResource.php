<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * API Resource normalizado para respuestas del contrato de ingesta `/api/v1/content/*`.
 *
 * @property Post|Page $resource
 */
class ContentEntryResource extends JsonResource
{
    public function __construct(
        Post|Page $resource,
        private readonly string $collectionKey,
        private readonly string $publicUrl,
        private readonly string $requestedLocale,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Post|Page $model */
        $model = $this->resource;
        $locale = $this->requestedLocale;
        $cover = $model->coverFile();

        return [
            'collection' => $this->collectionKey,
            'id' => $model->id,
            'slug' => $model->slug,
            'type' => $model->type,
            'locale' => $locale,
            'available_locales' => array_keys($model->getTranslations('title')),
            'title' => $model->getTranslation('title', $locale, false),
            'description' => $model->getTranslation('excerpt', $locale, false),
            'content' => $model->getTranslation('content', $locale, false),
            'status' => $model->status->value,
            'is_active' => $model->is_active,
            'featured' => $model->featured,
            'public_url' => $this->publicUrl,
            'youtube_url' => $model->youtube_url,
            'youtube_embed_url' => $model->youtube_embed_url,
            'cover' => $cover !== null ? (new FileResource($cover))->resolve($request) : null,
            'gallery' => $model->galleryFiles()
                ->map(static fn ($file): array => (new FileResource($file))->resolve($request))
                ->values()
                ->all(),
            'inline_files' => $model->inlineFiles()
                ->map(static fn ($file): array => (new FileResource($file))->resolve($request))
                ->values()
                ->all(),
            'categories' => $model->categories
                ->map(static fn ($category): array => (new CategoryResource($category, $locale))->resolve($request))
                ->values()
                ->all(),
            'tags' => $model->tags
                ->map(static fn ($tag): array => (new TagResource($tag, $locale))->resolve($request))
                ->values()
                ->all(),
            'seo' => [
                'title' => $model->getTranslation('seo_title', $locale, false),
                'description' => $model->getTranslation('seo_description', $locale, false),
                'keywords' => $model->getTranslation('seo_keywords', $locale, false),
            ],
            'published_at' => $model->published_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
        ];
    }
}
