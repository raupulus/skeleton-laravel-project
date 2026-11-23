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
     * @queryParam page int Número de página. Example: 1
     * @queryParam per_page int Elementos por página (entre 1 y 50). Example: 12
     *
     * @response 200 scenario="Listado paginado de páginas" {"success":true,"message":"","data":[{"id":1,"slug":"servicios","title":"Servicios","excerpt":"Resumen de servicios corporativos.","content":"<p>Contenido de la página de ejemplo.</p>","image":"pages/servicios.webp","image_url":"http://localhost:8000/storage/pages/servicios.webp","status":"published","published_at":"2026-01-15T10:00:00.000000Z","seo_title":"Servicios","seo_description":"Descripción SEO de servicios.","seo_keywords":"servicios, desarrollo","categories":[{"id":1,"slug":"corporativo","name":"Corporativo"}],"created_at":"2026-01-15T09:00:00.000000Z","updated_at":"2026-01-15T10:00:00.000000Z"}],"meta":{"current_page":1,"per_page":12,"total":1,"last_page":1}}
     *
     * @param  Request  $request  La petición HTTP con parámetros de paginación
     * @return JsonResponse Listado paginado de páginas con sus categorías
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = max(1, min($request->integer('per_page', 12), 50));

        $paginator = Page::publishedAndActive()
            ->with(['categories:id,slug,name', 'tags:id,slug,name', 'files.thumbnails'])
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
     * @urlParam slug string required Slug único de la página. Example: servicios
     *
     * @response 200 scenario="Detalle de página" {"success":true,"message":"","data":{"id":1,"slug":"servicios","title":"Servicios","excerpt":"Resumen de servicios corporativos.","content":"<p>Contenido de la página de ejemplo.</p>","image":"pages/servicios.webp","image_url":"http://localhost:8000/storage/pages/servicios.webp","status":"published","published_at":"2026-01-15T10:00:00.000000Z","seo_title":"Servicios","seo_description":"Descripción SEO de servicios.","seo_keywords":"servicios, desarrollo","categories":[{"id":1,"slug":"corporativo","name":"Corporativo"}],"created_at":"2026-01-15T09:00:00.000000Z","updated_at":"2026-01-15T10:00:00.000000Z"},"meta":null}
     * @response 404 scenario="Página no encontrada" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     *
     * @param  Request  $request  La petición HTTP actual
     * @param  string  $slug  El slug único de la página
     * @return JsonResponse Datos completos de la página con sus relaciones
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $page = Page::where('slug', $slug)
            ->publishedAndActive()
            ->with(['categories:id,slug,name', 'tags:id,slug,name', 'files.thumbnails'])
            ->firstOrFail();

        return $this->respondOk((new PageResource($page))->resolve($request));
    }
}
