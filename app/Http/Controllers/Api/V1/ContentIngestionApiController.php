<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Contracts\ContentCollectionHandler;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Content\StoreContentEntryRequest;
use App\Http\Requests\Api\V1\Content\UpdateContentEntryRequest;
use App\Models\User;
use App\Services\ContentIngestion\ContentIngestionRegistry;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador API v1 unificado para descubrir colecciones e ingerir, consultar,
 * actualizar y eliminar entradas de contenido en Markdown nativo.
 *
 * @group Ingesta de Contenidos
 *
 * @authenticated
 */
class ContentIngestionApiController extends BaseApiController
{
    public function __construct(
        private readonly ContentIngestionRegistry $registry,
    ) {}

    /**
     * Lista las colecciones habilitadas en la instancia actual junto con sus alias e idiomas.
     *
     * @response 200 scenario="Colecciones habilitadas" {"success":true,"message":"","data":[{"key":"blog","label":"Blog / Posts","aliases":["posts"],"content_format":"markdown","supports_translations":true,"available_locales":["es","en"]},{"key":"pages","label":"Páginas estáticas/dinámicas","aliases":[],"content_format":"markdown","supports_translations":true,"available_locales":["es","en"]}],"meta":null}
     */
    public function collections(): JsonResponse
    {
        return $this->respondOk($this->registry->describeCollections());
    }

    /**
     * Consulta una entrada por colección y slug (incluyendo borradores e inactivas)
     * para comprobar su estado antes de decidir POST frente a PUT/PATCH.
     *
     * @urlParam collection string required Colección destino (p. ej. blog, posts, pages). Example: blog
     * @urlParam slug string required Slug único de la entrada. Example: guia-ejemplo-markdown
     *
     * @queryParam locale string Idioma a devolver en los campos traducibles. Example: es
     *
     * @response 200 scenario="Detalle de entrada" {"success":true,"message":"","data":{"collection":"blog","id":1,"slug":"guia-ejemplo-markdown","type":"guide-novice","locale":"es","available_locales":["es"],"title":"Guía de ejemplo","description":"Resumen breve de ejemplo.","content":"## Introducción\n\nContenido en **Markdown**.","status":"draft","is_active":true,"featured":false,"public_url":"http://localhost/blog/guia-ejemplo-markdown","cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"seo":{"title":"Guía de ejemplo","description":"Resumen breve de ejemplo.","keywords":"markdown, api"},"published_at":null,"created_at":"2026-11-23T12:00:00.000000Z","updated_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 404 scenario="Colección o entrada no encontrada" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     */
    public function show(Request $request, string $collection, string $slug): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->respondError(__('messages.api_content_collection_not_found'), 404);
        }

        $record = $handler->findBySlug($slug);
        if ($record === null) {
            return $this->respondError(__('messages.api_not_found'), 404);
        }

        return $this->respondOk($handler->toResponseArray($record, $request));
    }

    /**
     * Crea una nueva entrada en la colección indicada validando el contrato estándar.
     * Devuelve 409 Conflict si el slug ya existe en esa colección.
     *
     * @urlParam collection string required Colección destino (p. ej. blog, posts, pages). Example: blog
     *
     * @response 201 scenario="Entrada creada" {"success":true,"message":"Entrada creada correctamente.","data":{"collection":"blog","id":1,"slug":"guia-ejemplo-markdown","type":"guide-novice","locale":"es","available_locales":["es"],"title":"Guía de ejemplo","description":"Resumen breve de ejemplo.","content":"## Introducción\n\nContenido en **Markdown**.","status":"draft","is_active":true,"featured":false,"public_url":"http://localhost/blog/guia-ejemplo-markdown","cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"seo":{"title":"Guía de ejemplo","description":"Resumen breve de ejemplo.","keywords":"markdown, api"},"published_at":null,"created_at":"2026-11-23T12:00:00.000000Z","updated_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 409 scenario="Slug duplicado" {"success":false,"message":"Ya existe una entrada con ese slug en la colección indicada.","data":null,"meta":null}
     */
    public function store(StoreContentEntryRequest $request, string $collection): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->respondError(__('messages.api_content_collection_not_found'), 404);
        }

        $dto = $request->toDto();
        if ($dto->slug !== null && $handler->findBySlug($dto->slug) !== null) {
            return $this->respondError(__('messages.api_content_conflict'), 409);
        }

        /** @var User $actor */
        $actor = $request->user();

        try {
            $record = $handler->create($dto, $actor);
        } catch (UniqueConstraintViolationException) {
            return $this->respondError(__('messages.api_content_conflict'), 409);
        }

        return $this->respondCreated(
            data: $handler->toResponseArray($record, $request),
            message: __('messages.api_content_created'),
        );
    }

    /**
     * Actualiza una entrada existente (PUT reemplazo completo del idioma indicado o PATCH parcial).
     *
     * @urlParam collection string required Colección destino. Example: blog
     * @urlParam slug string required Slug de la entrada existente. Example: guia-ejemplo-markdown
     *
     * @response 200 scenario="Entrada actualizada" {"success":true,"message":"Entrada actualizada correctamente.","data":{"collection":"blog","id":1,"slug":"guia-ejemplo-markdown","type":"guide-novice","locale":"en","available_locales":["es","en"],"title":"Sample guide","description":"Short summary.","content":"## Introduction\n\nContent in **Markdown**.","status":"published","is_active":true,"featured":false,"public_url":"http://localhost/blog/guia-ejemplo-markdown","cover":null,"gallery":[],"inline_files":[],"categories":[],"tags":[],"seo":{"title":"Sample guide","description":"Short summary.","keywords":"markdown, api"},"published_at":"2026-11-23T12:00:00.000000Z","created_at":"2026-11-23T12:00:00.000000Z","updated_at":"2026-11-23T12:05:00.000000Z"},"meta":null}
     * @response 404 scenario="Entrada no encontrada" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     */
    public function update(UpdateContentEntryRequest $request, string $collection, string $slug): JsonResponse
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->respondError(__('messages.api_content_collection_not_found'), 404);
        }

        $record = $handler->findBySlug($slug);
        if ($record === null) {
            return $this->respondError(__('messages.api_not_found'), 404);
        }

        /** @var User $actor */
        $actor = $request->user();
        $updated = $handler->update(
            record: $record,
            data: $request->toDto(),
            actor: $actor,
            isPatch: $request->isMethod('PATCH'),
        );

        return $this->respondOk(
            data: $handler->toResponseArray($updated, $request),
            message: __('messages.api_content_updated'),
        );
    }

    /**
     * Elimina lógicamente (SoftDeletes) la entrada indicada.
     *
     * @urlParam collection string required Colección destino. Example: blog
     * @urlParam slug string required Slug de la entrada a eliminar. Example: guia-ejemplo-markdown
     *
     * @response 204 scenario="Entrada eliminada" {}
     * @response 404 scenario="Entrada no encontrada" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     */
    public function destroy(string $collection, string $slug): JsonResponse|Response
    {
        $handler = $this->resolveCollection($collection);
        if ($handler === null) {
            return $this->respondError(__('messages.api_content_collection_not_found'), 404);
        }

        $record = $handler->findBySlug($slug);
        if ($record === null) {
            return $this->respondError(__('messages.api_not_found'), 404);
        }

        $handler->delete($record);

        return $this->respondNoContent();
    }

    private function resolveCollection(string $collection): ?ContentCollectionHandler
    {
        return $this->registry->resolve($collection);
    }
}
