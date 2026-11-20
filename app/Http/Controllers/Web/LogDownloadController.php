<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Actions\ResolveLogFileAction;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Controlador para la descarga segura de archivos de log del sistema.
 * Solo accesible para usuarios con rol admin o superadmin activos.
 */
class LogDownloadController extends Controller
{
    /**
     * Descarga un archivo de log de forma segura.
     */
    public function download(string $filename, ResolveLogFileAction $resolveLogFile): BinaryFileResponse
    {
        $user = auth()->user();
        abort_unless($user && $user->isActiveAdmin(), 403);

        $realPath = $resolveLogFile->resolve($filename);

        return response()->download($realPath);
    }
}
