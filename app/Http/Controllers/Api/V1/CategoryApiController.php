<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Controlador de la API para el acceso público a las categorías.
 * Las categorías son compartidas entre posts y páginas.
 *
 * @group Categorías
 */
class CategoryApiController extends BaseApiController
{
    /**
     * Devuelve un listado paginado, acotado y cacheado de categorías activas ordenadas.
     *
     * @unauthenticated
     *
     * @return JsonResponse Listado paginado de categorías activas
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min($request->integer('per_page', 50), 100));
        $page = max(1, $request->integer('page', 1));
        $version = (int) Cache::get('categories_cache_version', 1);
        $locale = app()->getLocale();

        $payload = Cache::remember(
            "api_categories_v{$version}_{$locale}_p{$page}_pp{$perPage}",
            300,
            static function () use ($perPage, $request): array {
                $paginator = Category::active()->ordered()->paginate($perPage);

                return [
                    'items' => $paginator->getCollection()
                        ->map(static fn (Category $category): array => (new CategoryResource($category))->resolve($request))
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
     * Devuelve el detalle de una categoría específica identificada por su slug.
     * Devuelve 404 si la categoría no existe o no está activa.
     *
     * @unauthenticated
     *
     * @param  Request  $request  La petición HTTP actual
     * @param  string  $slug  El slug único de la categoría
     * @return JsonResponse Datos de la categoría
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();

        return $this->respondOk((new CategoryResource($category))->resolve($request));
    }
}
