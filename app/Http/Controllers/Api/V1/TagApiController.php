<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Controlador de la API para el acceso público a las etiquetas.
 *
 * @group Etiquetas
 */
class TagApiController extends BaseApiController
{
    /**
     * Devuelve un listado paginado y cacheado de etiquetas activas ordenadas por nombre/slug.
     *
     * @unauthenticated
     *
     * @queryParam page int Número de página. Example: 1
     * @queryParam per_page int Elementos por página (entre 1 y 100). Example: 50
     *
     * @response 200 scenario="Listado paginado de etiquetas" {"success":true,"message":"","data":[{"id":1,"slug":"laravel","name":"Laravel","description":"Ecosistema Laravel."}],"meta":{"current_page":1,"per_page":50,"total":1,"last_page":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min($request->integer('per_page', 50), 100));
        $page = max(1, $request->integer('page', 1));
        $version = (int) Cache::get('tags_cache_version', 1);
        $locale = app()->getLocale();

        $payload = Cache::remember(
            "api_tags_v{$version}_{$locale}_p{$page}_pp{$perPage}",
            300,
            static function () use ($perPage, $request): array {
                $paginator = Tag::active()->orderBy('slug')->paginate($perPage);

                return [
                    'items' => $paginator->getCollection()
                        ->map(static fn (Tag $tag): array => (new TagResource($tag))->resolve($request))
                        ->values()
                        ->all(),
                    'meta' => [
                        'current_page' => $paginator->currentPage(),
                        'per_page' => $paginator->perPage(),
                        'total' => $paginator->total(),
                        'last_page' => $paginator->lastPage(),
                    ],
                ];
            }
        );

        return $this->respondOk($payload['items'], '', $payload['meta']);
    }

    /**
     * Devuelve el detalle de una etiqueta activa identificada por su slug.
     *
     * @unauthenticated
     *
     * @urlParam slug string required Slug único de la etiqueta. Example: laravel
     *
     * @response 200 scenario="Detalle de etiqueta" {"success":true,"message":"","data":{"id":1,"slug":"laravel","name":"Laravel","description":"Ecosistema Laravel."},"meta":null}
     * @response 404 scenario="Etiqueta no encontrada" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $tag = Tag::where('slug', $slug)->active()->firstOrFail();

        return $this->respondOk((new TagResource($tag))->resolve($request));
    }
}
