<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controlador web para servir, descargar, redimensionar bajo demanda y eliminar
 * archivos gestionados en la tabla `files` con control de privacidad e imágenes genéricas.
 */
class FileController extends Controller
{
    /**
     * Sirve el archivo en línea (o como descarga si no es seguro mostrarlo en navegador).
     */
    public function get(string $module, int $id, ?string $slug = null): BinaryFileResponse
    {
        $file = $this->findInModule($module, $id);

        if ($file === null) {
            return $this->genericResponse('not_found', 404);
        }

        if ($file->is_private && ! $this->canView($file)) {
            return $this->genericResponse('not_authorized', 403);
        }

        return $this->serveFile($file);
    }

    /**
     * Descarga el archivo con su nombre original manteniendo la comprobación de privacidad.
     */
    public function download(string $module, int $id, ?string $slug = null): BinaryFileResponse
    {
        $file = $this->findInModule($module, $id);

        if ($file === null) {
            return $this->genericResponse('not_found', 404);
        }

        if ($file->is_private && ! $this->canView($file)) {
            return $this->genericResponse('not_authorized', 403);
        }

        $relPath = $file->relativePath();
        $disk = Storage::disk($file->disk);

        if ($relPath === '' || ! $disk->exists($relPath)) {
            return $this->genericResponse('not_found', 404);
        }

        $absolutePath = $disk->path($relPath);
        if (! is_file($absolutePath)) {
            return $this->genericResponse('not_found', 404);
        }

        return response()->download(
            $absolutePath,
            $file->original_name ?: $file->name,
            File::cacheHeaders($file->is_private)
        );
    }

    /**
     * Redimensiona bajo demanda una imagen a uno de los anchos cerrados permitidos y la cachea en disco.
     */
    public function resizeAndGet(
        string $module,
        int $id,
        int $width,
        ?string $slug = null,
        ?FileStorageService $storageService = null,
    ): BinaryFileResponse {
        $file = $this->findInModule($module, $id);

        if ($file === null) {
            return $this->genericResponse('not_found', 404);
        }

        if ($file->is_private && ! $this->canView($file)) {
            return $this->genericResponse('not_authorized', 403);
        }

        if (! $file->isResizableImage()) {
            return $this->genericResponse('not_image', 422);
        }

        $storageService ??= app(FileStorageService::class);
        $resolved = $storageService->resolveOrGenerateResizedPath($file, $width);

        if ($resolved === null) {
            return $this->genericResponse('not_found', 404);
        }

        $disk = Storage::disk($resolved['disk']);
        if (! $disk->exists($resolved['path'])) {
            return $this->genericResponse('not_found', 404);
        }

        $absolutePath = $disk->path($resolved['path']);
        if (! is_file($absolutePath)) {
            return $this->genericResponse('not_found', 404);
        }

        return response()->file(
            $absolutePath,
            array_merge(File::cacheHeaders($file->is_private), ['Content-Type' => $resolved['mime']])
        );
    }

    /**
     * Elimina un archivo (y sus miniaturas físicas) previa autorización de propietario o administrador.
     */
    public function destroy(Request $request, int $id): Response|JsonResponse|RedirectResponse
    {
        $file = File::query()->find($id);

        if ($file === null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => __('messages.api_not_found')], 404);
            }

            return redirect()->back()->with('error', __('messages.api_not_found'));
        }

        $user = $request->user();
        if ($user === null || ! $user->can('delete', $file)) {
            abort(403, __('messages.api_forbidden'));
        }

        $file->delete();

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect()->back()->with('status', __('messages.file_deleted'));
    }

    /**
     * Busca el archivo verificando la coherencia del parámetro {module}.
     */
    private function findInModule(string $module, int $id): ?File
    {
        return File::query()->where('module', $module)->find($id);
    }

    /**
     * Comprueba si la petición actual puede visualizar un archivo privado.
     */
    private function canView(File $file): bool
    {
        $user = auth()->user() ?? auth('sanctum')->user();

        if ($user === null) {
            return false;
        }

        return $user->can('view', $file);
    }

    /**
     * Sirve el archivo real o devuelve la imagen genérica 404 si falta en disco.
     */
    private function serveFile(File $file): BinaryFileResponse
    {
        $relPath = $file->relativePath();
        $disk = Storage::disk($file->disk);

        if ($relPath === '' || ! $disk->exists($relPath)) {
            return $this->genericResponse('not_found', 404);
        }

        $absolutePath = $disk->path($relPath);
        if (! is_file($absolutePath)) {
            return $this->genericResponse('not_found', 404);
        }

        $headers = File::cacheHeaders($file->is_private);

        if (! in_array($file->mime_type, File::INLINE_MIMES, true)) {
            return response()->download($absolutePath, $file->original_name ?: $file->name, $headers);
        }

        return response()->file(
            $absolutePath,
            array_merge($headers, ['Content-Type' => $file->mime_type])
        );
    }

    /**
     * Devuelve una imagen genérica manteniendo el código HTTP real de error (403, 404, 422).
     */
    private function genericResponse(string $key, int $status): BinaryFileResponse
    {
        $path = File::genericImagePath($key);
        $mime = mime_content_type($path) ?: 'image/webp';

        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-store',
        ])->setStatusCode($status);
    }
}
