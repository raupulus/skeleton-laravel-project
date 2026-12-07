<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\DTOs\ContentEntryData;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

/**
 * Resuelve y sincroniza categorías (principal, subcategoría con parent_id y relacionadas)
 * y etiquetas (principal y secundarias) según las políticas configuradas en `config/content_ingestion.php`.
 */
class TaxonomyResolver
{
    /**
     * Resuelve los IDs y metadatos pivot (`is_primary`, `position`) de categorías.
     *
     * @return array<int, array{is_primary: bool, position: int}>
     */
    public function resolveCategories(ContentEntryData $data): array
    {
        $policy = (string) config('content_ingestion.unknown_categories_policy', 'create');
        $allowCreate = $policy === 'create';

        $syncPayload = [];
        $position = 0;

        $primaryCategory = null;
        if ($data->category !== null && trim($data->category) !== '') {
            $primaryCategory = $this->findOrCreateCategory($data->category, $data->locale, null, $allowCreate);
            if ($primaryCategory !== null) {
                $syncPayload[$primaryCategory->id] = [
                    'is_primary' => true,
                    'position' => $position++,
                ];
            }
        }

        if ($data->subcategory !== null && trim($data->subcategory) !== '') {
            $subCategory = $this->findOrCreateCategory(
                rawSlug: $data->subcategory,
                locale: $data->locale,
                parentId: $primaryCategory?->id,
                allowCreate: $allowCreate,
            );
            if ($subCategory !== null && ! isset($syncPayload[$subCategory->id])) {
                $syncPayload[$subCategory->id] = [
                    'is_primary' => $syncPayload === [],
                    'position' => $position++,
                ];
            }
        }

        foreach ($data->categories as $rawCategory) {
            if (trim($rawCategory) === '') {
                continue;
            }

            $category = $this->findOrCreateCategory($rawCategory, $data->locale, null, $allowCreate);
            if ($category === null || isset($syncPayload[$category->id])) {
                continue;
            }

            $syncPayload[$category->id] = [
                'is_primary' => $syncPayload === [],
                'position' => $position++,
            ];
        }

        return $syncPayload;
    }

    /**
     * Resuelve los IDs y metadatos pivot (`is_primary`, `position`) de etiquetas.
     *
     * @return array<int, array{is_primary: bool, position: int}>
     */
    public function resolveTags(ContentEntryData $data): array
    {
        $policy = (string) config('content_ingestion.unknown_tags_policy', 'create');
        $allowCreate = $policy === 'create';

        $syncPayload = [];
        $position = 0;

        if ($data->tag !== null && trim($data->tag) !== '') {
            $primaryTag = $this->findOrCreateTag($data->tag, $data->locale, $allowCreate);
            if ($primaryTag !== null) {
                $syncPayload[$primaryTag->id] = [
                    'is_primary' => true,
                    'position' => $position++,
                ];
            }
        }

        foreach ($data->tags as $rawTag) {
            if (trim($rawTag) === '') {
                continue;
            }

            $tag = $this->findOrCreateTag($rawTag, $data->locale, $allowCreate);
            if ($tag === null || isset($syncPayload[$tag->id])) {
                continue;
            }

            $syncPayload[$tag->id] = [
                'is_primary' => $syncPayload === [],
                'position' => $position++,
            ];
        }

        return $syncPayload;
    }

    /**
     * Busca una categoría existente por slug o la crea si la política lo permite.
     * Nunca altera el parent_id de categorías ya existentes para evitar efectos secundarios globales.
     */
    private function findOrCreateCategory(
        string $rawSlug,
        string $locale,
        ?int $parentId,
        bool $allowCreate,
    ): ?Category {
        $cleanInput = $this->sanitizeRawInput($rawSlug);
        $slug = Str::slug($cleanInput);
        if ($slug === '') {
            return null;
        }

        $existing = Category::query()->where('slug', $slug)->first();
        if ($existing !== null) {
            return $existing;
        }

        if (! $allowCreate) {
            return null;
        }

        $label = $this->resolveDisplayLabel($cleanInput, $slug);

        try {
            return Category::query()->create([
                'parent_id' => $parentId,
                'slug' => $slug,
                'name' => $this->localizedLabelMap($label, $locale),
                'is_active' => true,
                'order' => 0,
            ]);
        } catch (UniqueConstraintViolationException) {
            return Category::query()->where('slug', $slug)->first();
        }
    }

    /**
     * Busca una etiqueta por slug o la crea si la política lo permite.
     */
    private function findOrCreateTag(string $rawSlug, string $locale, bool $allowCreate): ?Tag
    {
        $cleanInput = $this->sanitizeRawInput($rawSlug);
        $slug = Str::slug($cleanInput);
        if ($slug === '') {
            return null;
        }

        $existing = Tag::query()->where('slug', $slug)->first();
        if ($existing !== null) {
            return $existing;
        }

        if (! $allowCreate) {
            return null;
        }

        $label = $this->resolveDisplayLabel($cleanInput, $slug);

        try {
            return Tag::query()->create([
                'slug' => $slug,
                'name' => $this->localizedLabelMap($label, $locale),
                'is_active' => true,
            ]);
        } catch (UniqueConstraintViolationException) {
            return Tag::query()->where('slug', $slug)->first();
        }
    }

    /**
     * Elimina HTML, colapsa espacios y acota la longitud del nombre recibido.
     */
    private function sanitizeRawInput(string $rawInput): string
    {
        $plain = strip_tags($rawInput);
        $collapsed = preg_replace('/\s+/u', ' ', trim($plain));

        return mb_substr(is_string($collapsed) ? $collapsed : trim($plain), 0, 100);
    }

    /**
     * Conserva el texto original limpio (tildes, mayúsculas y puntuación como Node.js o C++)
     * y solo humaniza automáticamente cuando la entrada es un slug kebab-case ASCII puro.
     */
    private function resolveDisplayLabel(string $cleanInput, string $slug): string
    {
        if ($cleanInput === '' || preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $cleanInput) === 1) {
            return Str::headline(str_replace('-', ' ', $slug));
        }

        return $cleanInput;
    }

    /**
     * Inicializa el nombre generado automáticamente para todos los idiomas disponibles
     * evitando etiquetas o categorías en blanco al cambiar de idioma en la web.
     *
     * @return array<string, string>
     */
    private function localizedLabelMap(string $label, string $locale): array
    {
        $locales = array_values(array_unique(array_merge(
            [$locale],
            array_map('strval', (array) config('locales.available', ['es', 'en']))
        )));

        return array_fill_keys($locales, $label);
    }
}
