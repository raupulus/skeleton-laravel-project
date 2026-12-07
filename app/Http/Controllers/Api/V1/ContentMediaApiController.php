<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Content\ReplaceContentMediaRequest;
use App\Http\Requests\Api\V1\Content\UpdateContentMediaRequest;
use App\Http\Requests\Api\V1\Content\UploadContentMediaRequest;
use App\Http\Resources\FileResource;
use App\Models\File;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use InvalidArgumentException;

/**
 * Controlador API v1 para la subida, edición de metadatos y reemplazo in-place
 * de archivos multimedia (Paso 1 del contrato de ingesta).
 *
 * @group Ingesta de Contenidos
 *
 * @authenticated
 */
class ContentMediaApiController extends BaseApiController
{
    /**
     * Sube una imagen o documento seguro, lo optimiza a WebP sin metadatos EXIF/GPS,
     * genera sus miniaturas y devuelve el identificador `file_id` y URLs listas para enlazar.
     *
     * @bodyParam file file required Imagen o PDF válido (máx 20 MB, sin SVG).
     * @bodyParam module string Módulo funcional destino (por defecto content). Example: content
     * @bodyParam alt string Texto alternativo accesible de la imagen. Example: Portada del artículo
     * @bodyParam title string Título descriptivo del archivo. Example: Portada principal
     * @bodyParam is_private boolean Indica si el archivo debe restringirse a propietarios/admins. Example: false
     * @bodyParam deduplicate boolean Si es true, reutiliza un archivo existente con igual SHA-256 en el mismo módulo y privacidad (devuelve 200). Example: false
     *
     * @response 200 scenario="Archivo duplicado reutilizado por SHA-256 (deduplicate=true)" {"success":true,"message":"Archivo multimedia reutilizado por coincidencia SHA-256.","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp","large":"http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 201 scenario="Archivo multimedia procesado" {"success":true,"message":"Archivo multimedia subido correctamente.","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp","large":"http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 422 scenario="Archivo inválido o no permitido" {"success":false,"message":"El archivo enviado no tiene un formato seguro permitido.","data":null,"meta":null}
     */
    public function store(UploadContentMediaRequest $request, FileStorageService $storageService): JsonResponse
    {
        $validated = $request->validated();

        try {
            $result = $storageService->storeOrReuseUploadedFile(
                uploadedFile: $request->file('file'),
                module: (string) ($validated['module'] ?? 'content'),
                isPrivate: (bool) ($validated['is_private'] ?? false),
                owner: $request->user(),
                alt: $validated['alt'] ?? null,
                title: $validated['title'] ?? null,
                deduplicate: (bool) ($validated['deduplicate'] ?? false),
            );
        } catch (InvalidArgumentException) {
            return $this->respondError(__('messages.api_media_invalid'), 422);
        }

        $payload = (new FileResource($result['file']))->resolve($request);

        if ($result['reused']) {
            return $this->respondOk(
                data: $payload,
                message: __('messages.api_media_reused'),
            );
        }

        return $this->respondCreated(
            data: $payload,
            message: __('messages.api_media_uploaded'),
        );
    }

    /**
     * Consulta los metadatos, dimensiones y miniaturas de un archivo multimedia autorizado.
     *
     * @urlParam file int required Identificador del archivo en `files`. Example: 42
     *
     * @response 200 scenario="Detalle del archivo" {"success":true,"message":"","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp","large":"http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 403 scenario="Archivo privado sin permisos" {"success":false,"message":"No tienes permisos para realizar esta acción.","data":null,"meta":null}
     */
    public function show(Request $request, File $file): JsonResponse
    {
        if ($file->is_private && ! $request->user()?->can('view', $file)) {
            return $this->respondError(__('messages.api_forbidden'), 403);
        }

        return $this->respondOk((new FileResource($file->loadMissing('thumbnails')))->resolve($request));
    }

    /**
     * Actualiza los textos accesibles (`alt` y `title`) de un archivo sin modificar el binario en disco.
     *
     * @urlParam file int required Identificador del archivo en `files`. Example: 42
     *
     * @response 200 scenario="Metadatos actualizados" {"success":true,"message":"Metadatos del archivo actualizados correctamente.","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":48210,"width":1280,"height":720,"alt":"Nuevo texto alternativo","title":"Nuevo título","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp","large":"http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No tienes permisos para realizar esta acción.","data":null,"meta":null}
     */
    public function update(UpdateContentMediaRequest $request, File $file, FileStorageService $storageService): JsonResponse
    {
        if (! $request->user()?->can('update', $file)) {
            return $this->respondError(__('messages.api_forbidden'), 403);
        }

        $validated = $request->validated();
        $updated = $storageService->updateMetadata(
            file: $file,
            alt: $validated['alt'] ?? null,
            title: $validated['title'] ?? null,
            updateAlt: array_key_exists('alt', $validated),
            updateTitle: array_key_exists('title', $validated),
        );

        return $this->respondOk(
            data: (new FileResource($updated))->resolve($request),
            message: __('messages.api_media_updated'),
        );
    }

    /**
     * Sustituye los píxeles de una imagen existente manteniendo exactamente su mismo `file_id`
     * y regenerando sus miniaturas in-place sin romper los enlaces del Markdown ya publicado.
     *
     * @urlParam file int required Identificador de la imagen a reemplazar. Example: 42
     *
     * @bodyParam file file required Nueva imagen válida (JPG, PNG, WebP, BMP, HEIC/AVIF).
     *
     * @response 200 scenario="Imagen reemplazada in-place" {"success":true,"message":"Imagen reemplazada correctamente manteniendo su identificador.","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada-v2.png","mime_type":"image/webp","is_image":true,"extension":"webp","size":51200,"width":1600,"height":900,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp","large":"http://localhost/file/thumbnail/get/content/5/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No tienes permisos para realizar esta acción.","data":null,"meta":null}
     * @response 422 scenario="Archivo destino no es imagen reemplazable (p. ej. PDF o GIF) o reemplazo inválido" {"success":false,"message":"El archivo enviado no tiene un formato seguro permitido.","data":null,"meta":null}
     */
    public function replace(ReplaceContentMediaRequest $request, File $file, FileStorageService $storageService): JsonResponse
    {
        if (! $request->user()?->can('update', $file)) {
            return $this->respondError(__('messages.api_forbidden'), 403);
        }

        try {
            $replaced = $storageService->replaceImage($file, $request->file('file'));
        } catch (InvalidArgumentException) {
            return $this->respondError(__('messages.api_media_invalid'), 422);
        }

        return $this->respondOk(
            data: (new FileResource($replaced))->resolve($request),
            message: __('messages.api_media_replaced'),
        );
    }

    /**
     * Elimina un registro multimedia autorizado junto con sus miniaturas y ficheros físicos en disco.
     *
     * @urlParam file int required Identificador del archivo a eliminar. Example: 42
     *
     * @response 204 scenario="Archivo eliminado" {}
     * @response 403 scenario="Sin permisos sobre el archivo" {"success":false,"message":"No tienes permisos para realizar esta acción.","data":null,"meta":null}
     */
    public function destroy(Request $request, File $file): JsonResponse|Response
    {
        if (! $request->user()?->can('delete', $file)) {
            return $this->respondError(__('messages.api_forbidden'), 403);
        }

        $file->delete();

        return $this->respondNoContent();
    }
}
