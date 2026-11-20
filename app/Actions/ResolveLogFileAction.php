<?php

declare(strict_types=1);

namespace App\Actions;

use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Resuelve y lee de forma segura archivos .log dentro de storage/logs,
 * previniendo path traversal, lectura de archivos no-log y DoS por memoria.
 */
class ResolveLogFileAction
{
    private const FILENAME_PATTERN = '/^[A-Za-z0-9._-]+\.log$/';

    /**
     * Formatea dinámicamente un tamaño en bytes a KB o MB legible.
     */
    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        return number_format($bytes / 1024, 2).' KB';
    }

    /**
     * Valida y devuelve la ruta real de un archivo .log dentro de storage/logs.
     *
     * @throws HttpException 403 si el nombre/ruta es inválido o sale de storage/logs; 404 si no existe.
     */
    public function resolve(string $filename): string
    {
        if (preg_match(self::FILENAME_PATTERN, $filename) !== 1) {
            abort(403);
        }

        $logsDir = realpath(storage_path('logs'));
        if ($logsDir === false) {
            abort(404);
        }

        $candidate = $logsDir.DIRECTORY_SEPARATOR.$filename;
        $realPath = realpath($candidate);

        if ($realPath === false || ! is_file($realPath)) {
            abort(404);
        }

        if (! str_starts_with($realPath, $logsDir.DIRECTORY_SEPARATOR)) {
            abort(403);
        }

        return $realPath;
    }

    /**
     * Lee las últimas $maxLines líneas de un archivo de log leyendo por bloques desde el final.
     *
     * @return array{content: string, truncated: bool}
     */
    public function readTail(string $realPath, int $maxLines = 500): array
    {
        $handle = fopen($realPath, 'rb');
        if ($handle === false) {
            return ['content' => '', 'truncated' => false];
        }

        try {
            fseek($handle, 0, SEEK_END);
            $position = ftell($handle);
            if ($position === false || $position === 0) {
                return ['content' => '', 'truncated' => false];
            }

            $chunkSize = 8192;
            $buffer = '';
            $lineCount = 0;
            $truncated = false;

            while ($position > 0 && $lineCount <= $maxLines) {
                $readLength = min($chunkSize, $position);
                $position -= $readLength;
                fseek($handle, $position, SEEK_SET);
                $chunk = fread($handle, $readLength);

                if ($chunk === false) {
                    break;
                }

                $buffer = $chunk.$buffer;
                $lineCount = substr_count($buffer, "\n");
            }

            if ($position > 0 || $lineCount > $maxLines) {
                $truncated = true;
                $lines = explode("\n", $buffer);
                $buffer = implode("\n", array_slice($lines, -$maxLines));
            }

            return ['content' => $buffer, 'truncated' => $truncated];
        } finally {
            fclose($handle);
        }
    }
}
