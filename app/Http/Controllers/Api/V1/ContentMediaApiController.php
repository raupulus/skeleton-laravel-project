<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\Content\UploadContentMediaRequest;
use App\Http\Resources\FileResource;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

/**
 * Controlador API v1 para la subida de imágenes y archivos multimedia (Paso 1 del contrato de ingesta).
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
     *
     * @response 201 scenario="Archivo multimedia procesado" {"success":true,"message":"Archivo multimedia subido correctamente.","data":{"id":42,"module":"content","name":"01jdemoulidwebp.webp","original_name":"portada.png","mime_type":"image/webp","extension":"webp","size":48210,"width":1280,"height":720,"alt":"Portada del artículo","title":"Portada principal","is_private":false,"url":"http://localhost/file/get/content/42/01jdemoulidwebp.webp","download_url":"http://localhost/file/download/content/42/01jdemoulidwebp.webp","thumbnails":{"micro":"http://localhost/file/thumbnail/get/content/1/01jdemoulidwebp.webp","small":"http://localhost/file/thumbnail/get/content/2/01jdemoulidwebp.webp","medium":"http://localhost/file/thumbnail/get/content/3/01jdemoulidwebp.webp","normal":"http://localhost/file/thumbnail/get/content/4/01jdemoulidwebp.webp"},"created_at":"2026-11-23T12:00:00.000000Z"},"meta":null}
     * @response 422 scenario="Archivo inválido o no permitido" {"success":false,"message":"El archivo enviado no tiene un formato seguro permitido.","data":null,"meta":null}
     */
    public function store(UploadContentMediaRequest $request, FileStorageService $storageService): JsonResponse
    {
        $validated = $request->validated();

        try {
            $file = $storageService->storeUploadedFile(
                uploadedFile: $request->file('file'),
                module: (string) ($validated['module'] ?? 'content'),
                isPrivate: (bool) ($validated['is_private'] ?? false),
                owner: $request->user(),
                alt: $validated['alt'] ?? null,
                title: $validated['title'] ?? null,
            );
        } catch (InvalidArgumentException) {
            return $this->respondError(__('messages.api_media_invalid'), 422);
        }

        return $this->respondCreated(
            data: (new FileResource($file))->resolve($request),
            message: __('messages.api_media_uploaded'),
        );
    }
}
