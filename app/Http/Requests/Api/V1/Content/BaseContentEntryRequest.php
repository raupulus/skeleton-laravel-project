<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Enums\ContentStatus;
use App\Models\User;
use App\Rules\ValidContentFile;
use App\Services\ContentIngestion\ContentIngestionRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest base compartido para validar el contrato JSON de ingesta y actualización de entradas.
 */
abstract class BaseContentEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Construye el DTO tipado a partir de la carga validada y los campos enviados.
     */
    public function toDto(): ContentEntryData
    {
        return ContentEntryData::fromValidated(
            validated: $this->validated(),
            rawInput: $this->all(),
        );
    }

    /**
     * Reglas compartidas del contrato de contenido, adaptadas a creación, PUT o PATCH.
     *
     * @return array<string, mixed>
     */
    protected function contractRules(bool $isCreate, bool $isPatch): array
    {
        $availableLocales = (array) config('locales.available', ['es', 'en']);
        $requiredOrSometimes = $isPatch ? 'sometimes' : 'required';

        $actor = $this->user();
        $actorUser = $actor instanceof User ? $actor : null;

        $rules = [
            'locale' => ['nullable', 'string', Rule::in($availableLocales)],
            'slug' => $isCreate
                ? ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/']
                : ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'title' => [$requiredOrSometimes, 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:64'],
            'status' => ['nullable', 'string', Rule::enum(ContentStatus::class)],
            'is_active' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
            'content' => [$requiredOrSometimes, 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'subcategory' => ['nullable', 'string', 'max:100'],
            'categories' => ['nullable', 'array', 'max:20'],
            'categories.*' => ['string', 'max:100'],
            'tag' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'array', 'max:30'],
            'tags.*' => ['string', 'max:100'],
            'cover_file_id' => ['nullable', 'integer', new ValidContentFile($actorUser, requireImage: true)],
            'inline_file_ids' => ['nullable', 'array', 'max:50'],
            'inline_file_ids.*' => ['integer', new ValidContentFile($actorUser, requireImage: false)],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*.file_id' => ['required', 'integer', new ValidContentFile($actorUser, requireImage: true)],
            'gallery.*.alt' => ['nullable', 'string', 'max:255'],
            'gallery.*.caption' => ['nullable', 'string', 'max:500'],
            'gallery.*.position' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'string', 'max:160'],
            'seo.description' => ['nullable', 'string', 'max:320'],
            'seo.keywords' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'created_at' => ['nullable', 'date'],
            'updated_at' => ['nullable', 'date'],
            'related_files' => ['nullable', 'array', 'max:50'],
            'related_files.*' => ['string', 'max:255'],
            'extra' => ['nullable', 'array'],
        ];

        $handler = $this->resolveHandlerSafely();
        if ($handler !== null) {
            $rules = array_merge($rules, $handler->extraRules($isPatch));
        }

        return $rules;
    }

    /**
     * Resuelve el handler de la colección de la ruta actual sin fallar cuando Scribe inspecciona la clase.
     */
    private function resolveHandlerSafely(): ?ContentCollectionHandler
    {
        $collection = $this->route('collection');
        if (! is_string($collection) || $collection === '') {
            return null;
        }

        return app(ContentIngestionRegistry::class)->resolve($collection);
    }
}
