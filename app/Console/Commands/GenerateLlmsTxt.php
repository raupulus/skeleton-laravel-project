<?php

namespace App\Console\Commands;

use App\Services\LlmsTxtService;
use Illuminate\Console\Command;

/**
 * Comando Artisan para generar el archivo public/llms.txt
 * siguiendo la especificación oficial de llmstxt.org.
 */
class GenerateLlmsTxt extends Command
{
    /** @var string Firma del comando Artisan */
    protected $signature = 'llms:generate {--path= : Ruta alternativa para guardar el archivo generado}';

    /** @var string Descripción del comando Artisan */
    protected $description = 'Genera el archivo public/llms.txt siguiendo la especificación llmstxt.org';

    /**
     * Ejecuta la generación del archivo llms.txt.
     *
     * @param  LlmsTxtService  $llmsTxtService  Servicio generador de llms.txt
     * @return int Código de salida del comando
     */
    public function handle(LlmsTxtService $llmsTxtService): int
    {
        $this->info('Generando llms.txt...');
        $customPath = $this->option('path');
        $path = $llmsTxtService->generate(is_string($customPath) && $customPath !== '' ? $customPath : null);
        $this->info('Archivo llms.txt generado en: '.$path);

        return Command::SUCCESS;
    }
}
