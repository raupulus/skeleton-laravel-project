<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ManualPdfService;
use Illuminate\Console\Command;
use RuntimeException;

/**
 * Comando para generar PDFs de los manuales de la plataforma delegando en ManualPdfService.
 */
class GenerateManualPdf extends Command
{
    /**
     * Nombre y firma del comando.
     *
     * @var string
     */
    protected $signature = 'manual:generate-pdf';

    /**
     * Descripción del comando.
     *
     * @var string
     */
    protected $description = 'Genera un PDF por cada role a partir de los manuales en docs/manual/';

    /**
     * Ejecutar el comando.
     */
    public function handle(ManualPdfService $manualPdfService): int
    {
        $this->info('');
        $this->info('╔══════════════════════════════════════════════╗');
        $this->info('║   Generación de PDFs de manuales            ║');
        $this->info('╚══════════════════════════════════════════════╝');
        $this->info('');

        try {
            $generatedFiles = $manualPdfService->generateAll(
                onEvent: function (string $type, string $message): void {
                    match ($type) {
                        'section' => $this->info("📄 Procesando: {$message}"),
                        'file' => $this->line("   ├── {$message}"),
                        'warn' => $this->warn("   ⚠ {$message}"),
                        'generated' => $this->info("   ✅ PDF generado: {$message}"),
                        default => $this->line("   {$message}"),
                    };
                }
            );
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return Command::FAILURE;
        }

        $this->info('══════════════════════════════════════════════');
        $this->info('✅ '.count($generatedFiles).' PDF(s) generado(s) correctamente:');

        foreach ($generatedFiles as $file) {
            $this->line('   📁 '.str_replace(base_path().'/', '', $file));
        }

        $this->info('');

        return Command::SUCCESS;
    }
}
