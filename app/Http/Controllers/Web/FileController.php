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
    public function get(Request $request, string $module, int $id, ?string $slug = null): Response
    {
        $file = $this->findInModule($module, $id);

        if ($file === null) {
            return $this->genericResponse('not_found', 404);
        }

        if ($file->is_private && ! $this->canView($file)) {
            return $this->genericResponse('not_authorized', 403);
        }

        return $this->serveFile($request, $file);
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
        Request $request,
        string $module,
        int $id,
        int $width,
        ?string $slug = null,
        ?FileStorageService $storageService = null,
    ): Response {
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

        $etag = $this->computeEtag($absolutePath);
        $headers = array_merge(File::cacheHeaders($file->is_private), [
            'Content-Type' => $resolved['mime'],
            'ETag' => $etag,
        ]);

        if ($this->matchesIfNoneMatch($request, $etag)) {
            return response('', 304, $headers);
        }

        return response()->file($absolutePath, $headers);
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
     * Sirve el archivo real con soporte `ETag` / `304 Not Modified`, o devuelve 404 si falta en disco.
     */
    private function serveFile(Request $request, File $file): Response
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

        $etag = $this->computeEtag($absolutePath, $file->sha256);
        $headers = array_merge(File::cacheHeaders($file->is_private), ['ETag' => $etag]);

        if (! in_array($file->mime_type, File::INLINE_MIMES, true)) {
            return response()->download($absolutePath, $file->original_name ?: $file->name, $headers);
        }

        if ($this->matchesIfNoneMatch($request, $etag)) {
            return response('', 304, $headers);
        }

        return response()->file(
            $absolutePath,
            array_merge($headers, ['Content-Type' => $file->mime_type])
        );
    }

    /**
     * Calcula una etiqueta ETag determinista basada en SHA-256 o huella de disco.
     */
    private function computeEtag(string $absolutePath, ?string $sha256 = null): string
    {
        if (is_string($sha256) && $sha256 !== '') {
            return '"'.$sha256.'"';
        }

        return '"'.sha1($absolutePath.'|'.((int) @filemtime($absolutePath)).'|'.((int) @filesize($absolutePath))).'"';
    }

    /**
     * Comprueba si la cabecera `If-None-Match` coincide con el ETag actual.
     */
    private function matchesIfNoneMatch(Request $request, string $etag): bool
    {
        $clientEtags = $request->getETags();

        return in_array($etag, $clientEtags, true) || in_array('*', $clientEtags, true);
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
