<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ContentStatus;
use Carbon\Carbon;

/**
 * DTO inmutable que representa el contrato normalizado de entrada para ingesta
 * y actualización de contenidos mediante la API REST v1.
 */
readonly class ContentEntryData
{
    /**
     * @param  list<string>  $categories
     * @param  list<string>  $tags
     * @param  list<int>  $inlineFileIds
     * @param  list<array{file_id: int, alt?: string|null, caption?: string|null, position?: int|null}>  $gallery
     * @param  list<string>  $relatedFiles
     * @param  array<string, mixed>  $extra
     * @param  list<string>  $presentFields
     */
    public function __construct(
        public string $locale,
        public ?string $slug,
        public ?string $title,
        public ?string $type,
        public ?ContentStatus $status,
        public ?bool $isActive,
        public ?bool $featured,
        public ?string $description,
        public ?string $content,
        public ?string $category,
        public ?string $subcategory,
        public array $categories,
        public ?string $tag,
        public array $tags,
        public ?int $coverFileId,
        public array $inlineFileIds,
        public array $gallery,
        public ?string $youtubeUrl,
        public ?string $seoTitle,
        public ?string $seoDescription,
        public ?string $seoKeywords,
        public ?Carbon $publishedAt,
        public ?Carbon $createdAt,
        public ?Carbon $updatedAt,
        public array $relatedFiles,
        public array $extra,
        public array $presentFields,
    ) {}

    /**
     * Construye el DTO a partir de datos ya validados por FormRequest y la carga cruda
     * para distinguir campos omitidos frente a nulos explícitos en peticiones PATCH.
     *
     * @param  array<string, mixed>  $validated
     * @param  array<string, mixed>  $rawInput
     */
    public static function fromValidated(array $validated, array $rawInput = []): self
    {
        $defaultLocale = (string) config('locales.default', 'es');
        $locale = is_string($validated['locale'] ?? null) && $validated['locale'] !== ''
            ? $validated['locale']
            : $defaultLocale;

        $status = null;
        if (isset($validated['status']) && is_string($validated['status'])) {
            $status = ContentStatus::from($validated['status']);
        }

        $seo = is_array($validated['seo'] ?? null) ? $validated['seo'] : [];
        $galleryItems = [];
        foreach ((array) ($validated['gallery'] ?? []) as $item) {
            if (! is_array($item) || ! isset($item['file_id'])) {
                continue;
            }
            $galleryItems[] = [
                'file_id' => (int) $item['file_id'],
                'alt' => isset($item['alt']) ? (string) $item['alt'] : null,
                'caption' => isset($item['caption']) ? (string) $item['caption'] : null,
                'position' => isset($item['position']) ? (int) $item['position'] : null,
            ];
        }

        $source = $rawInput !== [] ? $rawInput : $validated;
        $presentFields = array_map('strval', array_keys($source));

        if (isset($source['seo']) && is_array($source['seo'])) {
            foreach (['title', 'description', 'keywords'] as $seoKey) {
                if (array_key_exists($seoKey, $source['seo'])) {
                    $presentFields[] = 'seo.'.$seoKey;
                }
            }
        }

        return new self(
            locale: $locale,
            slug: isset($validated['slug']) ? (string) $validated['slug'] : null,
            title: isset($validated['title']) ? (string) $validated['title'] : null,
            type: array_key_exists('type', $validated) && $validated['type'] !== null ? (string) $validated['type'] : null,
            status: $status,
            isActive: array_key_exists('is_active', $validated) && $validated['is_active'] !== null ? (bool) $validated['is_active'] : null,
            featured: array_key_exists('featured', $validated) && $validated['featured'] !== null ? (bool) $validated['featured'] : null,
            description: array_key_exists('description', $validated) && $validated['description'] !== null ? (string) $validated['description'] : null,
            content: array_key_exists('content', $validated) && $validated['content'] !== null ? (string) $validated['content'] : null,
            category: array_key_exists('category', $validated) && $validated['category'] !== null ? (string) $validated['category'] : null,
            subcategory: array_key_exists('subcategory', $validated) && $validated['subcategory'] !== null ? (string) $validated['subcategory'] : null,
            categories: array_values(array_map('strval', (array) ($validated['categories'] ?? []))),
            tag: array_key_exists('tag', $validated) && $validated['tag'] !== null ? (string) $validated['tag'] : null,
            tags: array_values(array_map('strval', (array) ($validated['tags'] ?? []))),
            coverFileId: isset($validated['cover_file_id']) ? (int) $validated['cover_file_id'] : null,
            inlineFileIds: array_values(array_map('intval', (array) ($validated['inline_file_ids'] ?? []))),
            gallery: $galleryItems,
            youtubeUrl: array_key_exists('youtube_url', $validated) && is_string($validated['youtube_url']) && trim($validated['youtube_url']) !== ''
                ? trim($validated['youtube_url'])
                : null,
            seoTitle: isset($seo['title']) ? (string) $seo['title'] : null,
            seoDescription: isset($seo['description']) ? (string) $seo['description'] : null,
            seoKeywords: isset($seo['keywords']) ? (string) $seo['keywords'] : null,
            publishedAt: self::parseDate($validated['published_at'] ?? null),
            createdAt: self::parseDate($validated['created_at'] ?? null),
            updatedAt: self::parseDate($validated['updated_at'] ?? null),
            relatedFiles: array_values(array_map('strval', (array) ($validated['related_files'] ?? []))),
            extra: is_array($validated['extra'] ?? null) ? $validated['extra'] : [],
            presentFields: $presentFields,
        );
    }

    /**
     * Comprueba si un campo fue enviado explícitamente en la petición actual.
     */
    public function hasField(string $field): bool
    {
        return in_array($field, $this->presentFields, true);
    }

    /**
     * Devuelve la cadena combinada de keywords SEO usando tag + tags[] como fallback.
     */
    public function resolvedSeoKeywords(): ?string
    {
        if ($this->seoKeywords !== null && trim($this->seoKeywords) !== '') {
            return $this->seoKeywords;
        }

        $allTags = array_values(array_unique(array_filter(array_merge(
            $this->tag !== null ? [$this->tag] : [],
            $this->tags,
        ))));

        return $allTags !== [] ? implode(', ', $allTags) : null;
    }

    private static function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return Carbon::parse($value)->timezone((string) config('app.timezone', 'UTC'));
    }
}
