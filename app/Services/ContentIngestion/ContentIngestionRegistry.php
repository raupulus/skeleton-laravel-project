<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion;

use App\Contracts\ContentCollectionHandler;
use InvalidArgumentException;

/**
 * Registro central de manejadores de colección habilitados en `config/content_ingestion.php`.
 * Permite descubrir colecciones disponibles y resolver dinámicamente cada endpoint `{collection}`.
 */
class ContentIngestionRegistry
{
    /**
     * Resuelve el handler registrado para una colección o alias.
     */
    public function resolve(string $collection): ?ContentCollectionHandler
    {
        $normalized = strtolower(trim($collection));
        if ($normalized === '') {
            return null;
        }

        /** @var array<string, class-string<ContentCollectionHandler>> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        /** @var array<string, string> $aliases */
        $aliases = (array) config('content_ingestion.aliases', []);

        $canonical = $aliases[$normalized] ?? $normalized;
        if (! isset($collections[$canonical])) {
            return null;
        }

        $handlerClass = $collections[$canonical];
        $handler = app($handlerClass);

        if (! $handler instanceof ContentCollectionHandler) {
            throw new InvalidArgumentException("{$handlerClass} must implement ".ContentCollectionHandler::class);
        }

        return $handler;
    }

    /**
     * Devuelve la descripción de todas las colecciones registradas para el endpoint de descubrimiento.
     *
     * @return list<array<string, mixed>>
     */
    public function describeCollections(): array
    {
        /** @var array<string, class-string<ContentCollectionHandler>> $collections */
        $collections = (array) config('content_ingestion.collections', []);
        $result = [];

        foreach ($collections as $key => $handlerClass) {
            $handler = app($handlerClass);
            if (! $handler instanceof ContentCollectionHandler) {
                continue;
            }

            $result[] = [
                'key' => $handler->key(),
                'label' => $handler->label(),
                'aliases' => $handler->aliases(),
                'content_format' => 'markdown',
                'supports_translations' => true,
                'available_locales' => array_values((array) config('locales.available', ['es', 'en'])),
            ];
        }

        return $result;
    }
}
