<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion\Handlers;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Enums\ContentStatus;
use App\Http\Resources\ContentEntryResource;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use App\Services\ContentIngestion\TaxonomyResolver;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Implementación base compartida para modelos editoriales compatibles (Post, Page y derivados)
 * con traducciones Spatie, Markdown nativo, taxonomía jerárquica y archivos polimórficos.
 */
abstract class AbstractModelIngestionHandler implements ContentCollectionHandler
{
    public function __construct(
        protected readonly TaxonomyResolver $taxonomyResolver,
    ) {}

    /**
     * Clase del modelo Eloquent gestionado por el handler.
     *
     * @return class-string<Post|Page>
     */
    abstract protected function modelClass(): string;

    /**
     * Calcula la URL pública canónica de la entrada.
     */
    abstract protected function publicUrl(Model $record): string;

    public function extraRules(bool $isPatch): array
    {
        return [];
    }

    public function findBySlug(string $slug): ?Model
    {
        $modelClass = $this->modelClass();

        return $modelClass::query()
            ->where('slug', $slug)
            ->with(['categories', 'tags', 'files.thumbnails'])
            ->first();
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $modelClass = $this->modelClass();
        $availableLocales = (array) config('locales.available', ['es', 'en']);
        $defaultLocale = (string) config('locales.default', 'es');
        $locale = isset($filters['locale']) && in_array($filters['locale'], $availableLocales, true)
            ? $filters['locale']
            : $defaultLocale;

        $query = $modelClass::query()->orderByDesc('updated_at')->orderByDesc('id');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['updated_since'])) {
            $query->where(
                'updated_at',
                '>=',
                $filters['updated_since']->copy()->timezone((string) config('app.timezone', 'UTC')),
            );
        }

        if (! empty($filters['q'])) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($filters['q']));
            $query->where(static function ($sub) use ($escaped, $locale): void {
                $sub->where('slug', 'ILIKE', "%{$escaped}%")
                    ->orWhere("title->{$locale}", 'ILIKE', "%{$escaped}%");
            });
        }

        $perPage = max(1, min(100, (int) ($filters['per_page'] ?? 25)));

        /** @var LengthAwarePaginator<int, Model> $paginator */
        $paginator = $query->paginate($perPage);

        return $paginator;
    }

    public function toSummaryArray(Model $record, Request $request): array
    {
        /** @var Post|Page $record */
        $rawLocale = $request->input('locale', $request->query('locale'));
        $locale = is_string($rawLocale) && $rawLocale !== ''
            ? $rawLocale
            : (string) config('locales.default', 'es');

        return [
            'collection' => $this->key(),
            'id' => $record->id,
            'slug' => $record->slug,
            'type' => $record->type,
            'locale' => $locale,
            'available_locales' => array_keys($record->getTranslations('title')),
            'title' => $record->getTranslation('title', $locale, false),
            'status' => $record->status->value,
            'is_active' => $record->is_active,
            'featured' => $record->featured,
            'public_url' => $this->publicUrl($record),
            'published_at' => $record->published_at,
            'created_at' => $record->created_at,
            'updated_at' => $record->updated_at,
        ];
    }

    public function create(ContentEntryData $data, User $actor): Model
    {
        return DB::transaction(function () use ($data, $actor): Model {
            $modelClass = $this->modelClass();
            /** @var Post|Page $record */
            $record = new $modelClass;

            $status = $data->status ?? ContentStatus::Draft;
            $publishedAt = $data->publishedAt;
            if ($status === ContentStatus::Published && $publishedAt === null) {
                $publishedAt = Carbon::now();
            }

            $record->slug = (string) $data->slug;
            $record->type = $data->type;
            $record->youtube_url = $data->youtubeUrl;
            $record->status = $status;
            $record->is_active = $data->isActive ?? true;
            $record->featured = $data->featured ?? false;
            $record->user_id = $actor->id;
            $record->published_at = $publishedAt;

            $this->applyLocaleTranslations($record, $data, isPatch: false);

            if ($data->createdAt !== null) {
                $record->created_at = $data->createdAt;
            }
            if ($data->updatedAt !== null) {
                $record->updated_at = $data->updatedAt;
            }

            $record->save();

            $this->syncRelations($record, $data, isPatch: false);

            return $record->load(['categories', 'tags', 'files.thumbnails']);
        });
    }

    public function update(Model $record, ContentEntryData $data, User $actor, bool $isPatch): Model
    {
        /** @var Post|Page $record */
        return DB::transaction(function () use ($record, $data, $isPatch): Model {
            if (! $isPatch || $data->hasField('type')) {
                $record->type = $data->type;
            }

            if (! $isPatch || $data->hasField('youtube_url')) {
                $record->youtube_url = $data->youtubeUrl;
            }

            if ($data->status !== null) {
                $record->status = $data->status;
                if ($data->status === ContentStatus::Published && $record->published_at === null && ! $data->hasField('published_at')) {
                    $record->published_at = Carbon::now();
                }
            }

            if ($data->hasField('is_active') && $data->isActive !== null) {
                $record->is_active = $data->isActive;
            } elseif (! $isPatch && $data->isActive !== null) {
                $record->is_active = $data->isActive;
            }

            if ($data->hasField('featured') && $data->featured !== null) {
                $record->featured = $data->featured;
            } elseif (! $isPatch && $data->featured !== null) {
                $record->featured = $data->featured;
            }

            if ($data->hasField('published_at')) {
                $record->published_at = $data->publishedAt;
            }

            $this->applyLocaleTranslations($record, $data, isPatch: $isPatch);

            if ($data->updatedAt !== null) {
                $record->updated_at = $data->updatedAt;
                $previousTimestamps = $record->timestamps;
                $record->timestamps = false;

                try {
                    $record->save();
                } finally {
                    $record->timestamps = $previousTimestamps;
                }
            } else {
                $record->save();
            }

            $this->syncRelations($record, $data, isPatch: $isPatch);

            return $record->load(['categories', 'tags', 'files.thumbnails']);
        });
    }

    public function delete(Model $record): void
    {
        $record->delete();
    }

    /**
     * @return array<string, mixed>
     */
    public function toResponseArray(Model $record, Request $request): array
    {
        /** @var Post|Page $record */
        $rawLocale = $request->input('locale', $request->query('locale'));
        $locale = is_string($rawLocale) && $rawLocale !== ''
            ? $rawLocale
            : (string) config('locales.default', 'es');

        return (new ContentEntryResource(
            resource: $record,
            collectionKey: $this->key(),
            publicUrl: $this->publicUrl($record),
            requestedLocale: $locale,
        ))->resolve($request);
    }

    /**
     * Asigna los campos traducibles únicamente para el idioma activo del payload
     * preservando intactas las traducciones existentes de otros idiomas.
     */
    private function applyLocaleTranslations(Post|Page $record, ContentEntryData $data, bool $isPatch): void
    {
        $locale = $data->locale;

        if (! $isPatch || $data->hasField('title')) {
            if ($data->title !== null) {
                $record->setTranslation('title', $locale, $data->title);
            }
        }

        if (! $isPatch || $data->hasField('content')) {
            $record->setTranslation('content', $locale, $data->content ?? '');
        }

        if (! $isPatch || $data->hasField('description')) {
            $record->setTranslation('excerpt', $locale, $data->description ?? '');
        }

        if (! $isPatch) {
            $seoTitle = $data->seoTitle ?? ($data->title ?? $record->getTranslation('title', $locale, false));
            if (is_string($seoTitle) && $seoTitle !== '') {
                $record->setTranslation('seo_title', $locale, $seoTitle);
            }

            $seoDesc = $data->seoDescription ?? ($data->description ?? $record->getTranslation('excerpt', $locale, false));
            if (is_string($seoDesc) && $seoDesc !== '') {
                $record->setTranslation('seo_description', $locale, $seoDesc);
            }

            $keywords = $data->resolvedSeoKeywords();
            if ($keywords !== null) {
                $record->setTranslation('seo_keywords', $locale, $keywords);
            }

            return;
        }

        if ($data->hasField('seo.title')) {
            $record->setTranslation('seo_title', $locale, $data->seoTitle ?? '');
        }

        if ($data->hasField('seo.description')) {
            $record->setTranslation('seo_description', $locale, $data->seoDescription ?? '');
        }

        if ($data->hasField('seo.keywords')) {
            $record->setTranslation('seo_keywords', $locale, $data->seoKeywords ?? '');
        }
    }

    /**
     * Sincroniza categorías, etiquetas y archivos polimórficos según si es creación/PUT o PATCH parcial.
     */
    private function syncRelations(Post|Page $record, ContentEntryData $data, bool $isPatch): void
    {
        if (! $isPatch || $data->hasField('category') || $data->hasField('subcategory') || $data->hasField('categories')) {
            $record->categories()->sync($this->taxonomyResolver->resolveCategories($data));
        }

        if (! $isPatch || $data->hasField('tag') || $data->hasField('tags')) {
            $record->tags()->sync($this->taxonomyResolver->resolveTags($data));
        }

        if (! $isPatch || $data->hasField('cover_file_id')) {
            $record->syncCoverFile($data->coverFileId, $data->title);
        }

        if (! $isPatch || $data->hasField('inline_file_ids')) {
            $record->syncInlineFiles($data->inlineFileIds);
        }

        if (! $isPatch || $data->hasField('gallery')) {
            $record->syncGalleryFiles($data->gallery);
        }
    }
}
