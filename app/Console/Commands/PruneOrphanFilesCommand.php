<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Elimina registros de `files` (y sus miniaturas y ficheros en disco)
 * que quedaron huérfanos sin vinculación en `fileables` tras exceder el período de gracia.
 */
class PruneOrphanFilesCommand extends Command
{
    /** @var string */
    protected $signature = 'files:prune-orphans
        {--hours=24 : Antigüedad mínima en horas antes de considerar huérfano un archivo}
        {--dry-run : Simula la poda mostrando cuántos archivos se eliminarían sin borrarlos}';

    /** @var string */
    protected $description = 'Elimina archivos huérfanos en la tabla files sin vínculos en fileables';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $dryRun = (bool) $this->option('dry-run');
        $cutoff = now()->subHours($hours);

        $query = File::query()
            ->where('created_at', '<=', $cutoff)
            ->whereNotExists(function ($sub): void {
                $sub->selectRaw('1')
                    ->from('fileables')
                    ->whereColumn('fileables.file_id', 'files.id');
            });

        $total = (clone $query)->count();

        if ($dryRun) {
            $this->info("[dry-run] Archivos huérfanos elegibles para poda (> {$hours}h): {$total}.");

            return self::SUCCESS;
        }

        if ($total === 0) {
            $this->info('No hay archivos huérfanos que limpiar.');

            return self::SUCCESS;
        }

        $deleted = 0;
        $query->chunkById(100, static function ($files) use (&$deleted): void {
            DB::transaction(static function () use ($files, &$deleted): void {
                foreach ($files as $file) {
                    /** @var File $file */
                    if ($file->delete()) {
                        $deleted++;
                    }
                }
            });
        });

        $this->info("Archivos huérfanos eliminados: {$deleted}.");

        return self::SUCCESS;
    }
}
