<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\FileThumbnail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controlador web para servir miniaturas pre-generadas de `file_thumbnails`
 * heredando el control de privacidad del archivo padre.
 */
class FileThumbnailController extends Controller
{
    /**
     * Sirve la miniatura verificando módulo, privacidad del padre, existencia física en disco y `ETag` (`304`).
     */
    public function get(Request $request, string $module, int $id, ?string $slug = null): Response
    {
        $thumbnail = FileThumbnail::query()
            ->with('file')
            ->where('module', $module)
            ->find($id);

        if ($thumbnail === null) {
            return $this->genericResponse('not_found', 404);
        }

        $file = $thumbnail->file;
        if ($file === null) {
            return $this->genericResponse('not_found', 404);
        }

        if ($file->is_private && ! $this->canView($file)) {
            return $this->genericResponse('not_authorized', 403);
        }

        $relPath = $thumbnail->relativePath();
        $disk = Storage::disk($thumbnail->disk);

        if ($relPath === '' || ! $disk->exists($relPath)) {
            return $this->genericResponse('not_found', 404);
        }

        $absolutePath = $disk->path($relPath);
        if (! is_file($absolutePath)) {
            return $this->genericResponse('not_found', 404);
        }

        $etag = '"'.sha1(($file->sha256 ?? '').'|'.$thumbnail->key.'|'.((int) @filemtime($absolutePath)).'|'.((int) @filesize($absolutePath))).'"';
        $headers = array_merge(File::cacheHeaders($file->is_private), [
            'Content-Type' => $thumbnail->mime_type,
            'ETag' => $etag,
        ]);

        $clientEtags = $request->getETags();
        if (in_array($etag, $clientEtags, true) || in_array('*', $clientEtags, true)) {
            return response('', 304, $headers);
        }

        return response()->file($absolutePath, $headers);
    }

    /**
     * Comprueba si el usuario actual puede acceder al archivo padre privado.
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
     * Devuelve una imagen genérica conservando el código HTTP real (403 / 404).
     */
    private function genericResponse(string $key, int $status): BinaryFileResponse
    {
        $path = FileThumbnail::genericImagePath($key);
        $mime = mime_content_type($path) ?: 'image/webp';

        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-store',
        ])->setStatusCode($status);
    }
}
