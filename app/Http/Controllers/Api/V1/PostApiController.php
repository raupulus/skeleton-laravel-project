<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador de la API para el acceso público a los posts del blog.
 * Endpoints disponibles sin autenticación.
 *
 * @group Posts
 */
class PostApiController extends BaseApiController
{
    /**
     * Devuelve un listado paginado de posts publicados y activos.
     * Soporta paginación con parámetro per_page (entre 1 y 50 por página).
     *
     * @unauthenticated
     *
     * @queryParam page int Número de página. Example: 1
     * @queryParam per_page int Elementos por página (entre 1 y 50). Example: 12
     *
     * @response 200 scenario="Listado paginado de posts" {"success":true,"message":"","data":[{"id":1,"slug":"articulo-ejemplo","title":"Artículo de ejemplo","excerpt":"Resumen breve del artículo.","content":"<p>Contenido HTML de ejemplo.</p>","image":"posts/ejemplo.webp","image_url":"http://localhost:8000/storage/posts/ejemplo.webp","status":"published","published_at":"2026-01-15T10:00:00.000000Z","seo_title":"Artículo de ejemplo","seo_description":"Descripción SEO de ejemplo.","seo_keywords":"laravel, api","categories":[{"id":1,"slug":"tecnologia","name":"Tecnología"}],"created_at":"2026-01-15T09:00:00.000000Z","updated_at":"2026-01-15T10:00:00.000000Z"}],"meta":{"current_page":1,"per_page":12,"total":1,"last_page":1}}
     *
     * @param  Request  $request  La petición HTTP con parámetros de paginación
     * @return JsonResponse Listado paginado de posts con sus categorías
     */
    public function index(Request $request): JsonResponse
    {
        // Acotar el número de resultados por página entre 1 y 50
        $perPage = max(1, min($request->integer('per_page', 12), 50));

        $paginator = Post::publishedAndActive()
            ->with(['categories:id,slug,name', 'tags:id,slug,name', 'files.thumbnails'])
            ->orderByDesc('published_at')
            ->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(static fn (Post $post): array => (new PostResource($post))->resolve($request))
            ->values()
            ->all();

        return $this->respondPaginated($paginator, $items);
    }

    /**
     * Devuelve el detalle de un post específico identificado por su slug.
     * Devuelve 404 si el post no existe, no está publicado o no está activo.
     *
     * @unauthenticated
     *
     * @urlParam slug string required Slug único del artículo. Example: articulo-ejemplo
     *
     * @response 200 scenario="Detalle de post" {"success":true,"message":"","data":{"id":1,"slug":"articulo-ejemplo","title":"Artículo de ejemplo","excerpt":"Resumen breve del artículo.","content":"<p>Contenido HTML de ejemplo.</p>","image":"posts/ejemplo.webp","image_url":"http://localhost:8000/storage/posts/ejemplo.webp","status":"published","published_at":"2026-01-15T10:00:00.000000Z","seo_title":"Artículo de ejemplo","seo_description":"Descripción SEO de ejemplo.","seo_keywords":"laravel, api","categories":[{"id":1,"slug":"tecnologia","name":"Tecnología"}],"author":{"id":1,"name":"Autor Ejemplo"},"created_at":"2026-01-15T09:00:00.000000Z","updated_at":"2026-01-15T10:00:00.000000Z"},"meta":null}
     * @response 404 scenario="Post no encontrado" {"success":false,"message":"Recurso no encontrado.","data":null,"meta":null}
     *
     * @param  Request  $request  La petición HTTP actual
     * @param  string  $slug  El slug único del post
     * @return JsonResponse Datos completos del post con sus relaciones
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $post = Post::where('slug', $slug)
            ->publishedAndActive()
            ->with(['categories:id,slug,name', 'tags:id,slug,name', 'user:id,name', 'files.thumbnails'])
            ->firstOrFail();

        return $this->respondOk((new PostResource($post))->resolve($request));
    }
}
