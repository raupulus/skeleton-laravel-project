<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

use App\Contracts\ContentCollectionHandler;
use App\DTOs\ContentEntryData;
use App\Enums\ContentStatus;
use App\Models\File;
use App\Models\User;
use App\Rules\ValidContentFile;
use App\Services\ContentIngestion\ContentIngestionRegistry;
use App\Support\YouTubeUrl;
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
        $preloadedFiles = $this->preloadReferencedFiles();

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
            'cover_file_id' => ['nullable', 'integer', new ValidContentFile($actorUser, requireImage: true, preloadedFiles: $preloadedFiles)],
            'inline_file_ids' => ['nullable', 'array', 'max:50'],
            'inline_file_ids.*' => ['integer', new ValidContentFile($actorUser, requireImage: false, preloadedFiles: $preloadedFiles)],
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*.file_id' => ['required', 'integer', new ValidContentFile($actorUser, requireImage: true, preloadedFiles: $preloadedFiles)],
            'gallery.*.alt' => ['nullable', 'string', 'max:255'],
            'gallery.*.caption' => ['nullable', 'string', 'max:500'],
            'gallery.*.position' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'youtube_url' => ['nullable', 'string', 'max:255', 'regex:'.YouTubeUrl::VALIDATION_REGEX],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'string', 'max:160'],
            'seo.description' => ['nullable', 'string', 'max:320'],
            'seo.keywords' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'updated_at' => ['nullable', 'date'],
            'related_files' => ['nullable', 'array', 'max:50'],
            'related_files.*' => ['string', 'max:255'],
            'extra' => ['nullable', 'array'],
        ];

        if ($isCreate) {
            $rules['created_at'] = ['nullable', 'date'];
        }

        $handler = $this->resolveHandlerSafely();
        if ($handler !== null) {
            $rules = array_merge($rules, $handler->extraRules($isPatch));
        }

        return $rules;
    }

    /**
     * Definición descriptiva de parámetros del contrato JSON para Scribe/OpenAPI.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function contractBodyParameters(bool $isCreate, bool $isPatch): array
    {
        $parameters = [
            'locale' => [
                'description' => 'Idioma objetivo de la traducción enviada (`es` o `en`). Por defecto `es`; nunca sobrescribe otros idiomas ya almacenados.',
                'example' => 'es',
            ],
            'slug' => [
                'description' => $isCreate
                    ? 'Identificador URL amigable único en kebab-case (obligatorio en POST).'
                    : 'Slug URL opcional; por defecto se conserva el identificador de la ruta.',
                'example' => 'guia-antenas-lora',
            ],
            'title' => [
                'description' => $isPatch
                    ? 'Título de la entrada en el idioma indicado (máx. 255 caracteres; opcional en PATCH).'
                    : 'Título de la entrada en el idioma indicado (máx. 255 caracteres).',
                'example' => 'Guía práctica de antenas LoRa',
            ],
            'type' => [
                'description' => 'Subtipo o formato editorial opcional (máx. 64 caracteres, p. ej. `guide-novice`, `tech-news`).',
                'example' => 'guide-novice',
            ],
            'status' => [
                'description' => 'Estado de publicación (`draft` o `published`). Por defecto `draft`.',
                'example' => 'draft',
            ],
            'is_active' => [
                'description' => 'Indica si la entrada está habilitada para mostrarse cuando su estado sea `published`. Por defecto `true`.',
                'example' => true,
            ],
            'featured' => [
                'description' => 'Marca si la entrada es destacada en listados. Por defecto `false`.',
                'example' => false,
            ],
            'description' => [
                'description' => 'Resumen corto / extracto editorial y fallback para meta description (máx. 1000 caracteres).',
                'example' => 'Resumen conciso sobre ganancia dBi y línea de visión en bandas ISM.',
            ],
            'content' => [
                'description' => $isPatch
                    ? 'Cuerpo principal en Markdown puro (opcional en PATCH; se almacena nativo y se sanea al renderizar).'
                    : 'Cuerpo principal en Markdown puro (se almacena nativo y se sanea al renderizar).',
                'example' => "## Introducción\n\nContenido en **Markdown** nativo.",
            ],
            'category' => [
                'description' => 'Nombre o slug de la categoría principal (`is_primary = true`, `position = 0`).',
                'example' => 'antenas',
            ],
            'subcategory' => [
                'description' => 'Nombre o slug de la subcategoría secundaria (`position = 1`); si se crea nueva hereda `category` como padre (nunca reparenta categorías ya existentes).',
                'example' => 'radiofrecuencia',
            ],
            'categories' => [
                'description' => 'Lista ordenada de categorías adicionales (máx. 20 elementos).',
                'example' => ['lora', 'hardware'],
            ],
            'categories.*' => [
                'description' => 'Nombre o slug de cada categoría adicional (máx. 100 caracteres).',
                'example' => 'lora',
            ],
            'tag' => [
                'description' => 'Nombre o slug de la etiqueta principal (`is_primary = true`, `position = 0`).',
                'example' => 'lora',
            ],
            'tags' => [
                'description' => 'Lista ordenada de etiquetas adicionales (máx. 30 elementos).',
                'example' => ['antenas', 'dbi'],
            ],
            'tags.*' => [
                'description' => 'Nombre o slug de cada etiqueta adicional (máx. 100 caracteres).',
                'example' => 'dbi',
            ],
            'cover_file_id' => [
                'description' => 'ID de un archivo de imagen subido previamente vía `POST /api/v1/content/media` (`role = cover`).',
                'example' => 41,
            ],
            'inline_file_ids' => [
                'description' => 'IDs de archivos referenciados dentro del Markdown (`role = inline`, máx. 50; admite imágenes y PDFs).',
                'example' => [42],
            ],
            'inline_file_ids.*' => [
                'description' => 'ID numérico de un registro `File` existente en disco y autorizado para el actor.',
                'example' => 42,
            ],
            'gallery' => [
                'description' => 'Imágenes adicionales ordenadas para la galería (`role = gallery`, máx. 30 elementos).',
                'example' => [
                    [
                        'file_id' => 43,
                        'alt' => 'Vista lateral de la instalación',
                        'caption' => 'Mástil en azotea despejada',
                        'position' => 0,
                    ],
                ],
            ],
            'gallery.*.file_id' => [
                'description' => 'ID de un registro `File` de tipo imagen válido en BD y disco.',
                'example' => 43,
            ],
            'gallery.*.alt' => [
                'description' => 'Texto alternativo accesible para esa imagen de galería (máx. 255 caracteres).',
                'example' => 'Vista lateral de la instalación',
            ],
            'gallery.*.caption' => [
                'description' => 'Pie de foto opcional en la galería (máx. 500 caracteres).',
                'example' => 'Mástil en azotea despejada',
            ],
            'gallery.*.position' => [
                'description' => 'Posición de ordenación en la galería (`0` a `1000`).',
                'example' => 0,
            ],
            'youtube_url' => [
                'description' => 'URL opcional de un vídeo de YouTube asociado a la entrada (`youtube.com/watch?v=...`, `youtu.be/...`, `embed/` o `shorts/`). Se expone también normalizada como `youtube_embed_url`.',
                'example' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            'seo' => [
                'description' => 'Metadatos SEO explícitos para el `locale` indicado (con fallback automático a `title`, `description` y `tag/tags`).',
                'example' => [
                    'title' => 'Guía de antenas LoRa | Skeleton',
                    'description' => 'Cómo elegir antenas y calcular ganancia en redes LoRa.',
                    'keywords' => 'lora, antenas, dbi',
                ],
            ],
            'seo.title' => [
                'description' => 'Título SEO personalizado (máx. 160 caracteres).',
                'example' => 'Guía de antenas LoRa | Skeleton',
            ],
            'seo.description' => [
                'description' => 'Meta descripción SEO personalizada (máx. 320 caracteres).',
                'example' => 'Cómo elegir antenas y calcular ganancia en redes LoRa.',
            ],
            'seo.keywords' => [
                'description' => 'Palabras clave SEO separadas por comas (máx. 255 caracteres).',
                'example' => 'lora, antenas, dbi',
            ],
            'published_at' => [
                'description' => 'Fecha de publicación en formato ISO 8601 (opcional).',
                'example' => '2026-11-23T10:00:00+01:00',
            ],
            'updated_at' => [
                'description' => 'Fecha de última edición en el sistema emisor en formato ISO 8601 (opcional).',
                'example' => '2026-11-23T10:00:00+01:00',
            ],
            'related_files' => [
                'description' => 'Lista informativa de rutas relativas o referencias auxiliares declaradas por el sistema emisor (máx. 50).',
                'example' => ['media/shared/esquema.webp'],
            ],
            'related_files.*' => [
                'description' => 'Identificador o ruta relativa declarativa (máx. 255 caracteres).',
                'example' => 'media/shared/esquema.webp',
            ],
            'extra' => [
                'description' => 'Objeto extensible específico de colección para proyectos derivados (en el skeleton base se valida como array opcional).',
                'example' => [],
            ],
        ];

        if ($isCreate) {
            $parameters['created_at'] = [
                'description' => 'Fecha original de creación en el sistema emisor en formato ISO 8601 (opcional, solo en POST).',
                'example' => '2026-11-20T09:00:00+01:00',
            ];
        }

        return $parameters;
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

    /**
     * Precarga en una única consulta los registros `File` referenciados para evitar N+1 en listas grandes.
     *
     * @return array<int, File>
     */
    private function preloadReferencedFiles(): array
    {
        $ids = [];

        $cover = $this->input('cover_file_id');
        if (is_int($cover) || (is_string($cover) && ctype_digit($cover))) {
            $ids[] = (int) $cover;
        }

        $inline = $this->input('inline_file_ids');
        if (is_array($inline)) {
            foreach ($inline as $item) {
                if (is_int($item) || (is_string($item) && ctype_digit($item))) {
                    $ids[] = (int) $item;
                }
            }
        }

        $gallery = $this->input('gallery');
        if (is_array($gallery)) {
            foreach ($gallery as $item) {
                $fileId = is_array($item) ? ($item['file_id'] ?? null) : null;
                if (is_int($fileId) || (is_string($fileId) && ctype_digit($fileId))) {
                    $ids[] = (int) $fileId;
                }
            }
        }

        $ids = array_values(array_unique($ids));
        if ($ids === []) {
            return [];
        }

        /** @var array<int, File> $files */
        $files = File::query()
            ->with('user:id,role')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id')
            ->all();

        return $files;
    }
}
