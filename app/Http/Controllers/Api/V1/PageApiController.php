<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador de la API para el acceso público a las páginas estáticas.
 * Endpoints disponibles sin autenticación.
 *
 * @group Páginas
 */
class PageApiController extends BaseApiController
{
    /**
     * Devuelve un listado paginado de páginas publicadas y activas.
     *
     * @unauthenticated
     *
     * @param  Request  $request  La petición HTTP con parámetros de paginación
     * @return JsonResponse Listado paginado de páginas con sus categorías
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min($request->integer('per_page', 12), 50));

        $paginator = Page::publishedAndActive()
            ->with('categories:id,slug,name')
            ->orderByDesc('published_at')
            ->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(static fn (Page $page): array => (new PageResource($page))->resolve($request))
            ->values()
            ->all();

        return $this->respondPaginated($paginator, $items);
    }

    /**
     * Devuelve el detalle de una página específica identificada por su slug.
     * Devuelve 404 si la página no existe, no está publicada o no está activa.
     *
     * @unauthenticated
     *
     * @param  Request  $request  La petición HTTP actual
     * @param  string  $slug  El slug único de la página
     * @return JsonResponse Datos completos de la página con sus relaciones
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $page = Page::where('slug', $slug)
            ->publishedAndActive()
            ->with('categories:id,slug,name')
            ->firstOrFail();

        return $this->respondOk((new PageResource($page))->resolve($request));
    }
}
