<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

/**
 * Comando Artisan para instalar y configurar inicialmente el proyecto
 * (entorno, dependencias, clave, enlace de storage, migraciones, seeders y assets).
 */
class ProjectInstall extends Command
{
    /**
     * La firma del comando en consola.
     *
     * @var string
     */
    protected $signature = 'project:install {--force : Ejecutar pasos de instalación sin confirmación en entornos no productivos}';

    /**
     * La descripción del comando.
     *
     * @var string
     */
    protected $description = 'Instala y configura el proyecto';

    /**
     * Ejecuta la instalación guiada o desatendida del proyecto.
     */
    public function handle(): int
    {
        $this->info('=== Instalación del proyecto ===');

        $isProduction = $this->laravel->isProduction();

        if ($isProduction) {
            if (! $this->input->isInteractive()) {
                $this->error('⛔ project:install no puede ejecutarse sin confirmación interactiva en producción.');

                return Command::FAILURE;
            }

            if (! $this->confirm('⚠️ Entorno de PRODUCCIÓN detectado. ¿Deseas continuar igualmente?', false)) {
                $this->warn('Instalación cancelada.');

                return Command::SUCCESS;
            }
        }

        if (! File::exists(base_path('.env')) && File::exists(base_path('.env.example'))) {
            File::copy(base_path('.env.example'), base_path('.env'));
            $this->info('✓ .env creado');
        }

        $unattended = (bool) $this->option('force') && ! $isProduction;

        if ($unattended || $this->confirm('¿Ejecutar composer install?', ! $isProduction)) {
            if (! $this->runShellCommand(['composer', 'install'])) {
                return Command::FAILURE;
            }
        }

        if ($unattended || $this->confirm('¿Ejecutar pnpm install?', ! $isProduction)) {
            if (! $this->runShellCommand(['pnpm', 'install'])) {
                return Command::FAILURE;
            }
        }

        if (! $this->hasConfiguredAppKey()) {
            if ($unattended || $this->confirm('¿Generar APP_KEY?', true)) {
                if ($this->call('key:generate', ['--force' => true]) !== Command::SUCCESS) {
                    return Command::FAILURE;
                }
            }
        } else {
            $this->line('→ APP_KEY ya configurada; se conserva la clave actual.');
        }

        if (! file_exists(public_path('storage'))) {
            $this->call('storage:link');
        }

        if ($unattended || $this->confirm('¿Ejecutar migraciones?', ! $isProduction)) {
            if ($this->call('migrate', ['--force' => $unattended || $isProduction]) !== Command::SUCCESS) {
                return Command::FAILURE;
            }
        }

        $this->copySeedImages();

        if (! $isProduction && ($unattended || $this->confirm('¿Ejecutar seeders de desarrollo?', true))) {
            if ($this->call('db:seed', ['--force' => true]) !== Command::SUCCESS) {
                return Command::FAILURE;
            }
        } elseif ($isProduction) {
            $this->line('→ Seeders omitidos automáticamente en producción.');
        }

        if ($unattended || $this->confirm('¿Compilar assets frontend (pnpm run build)?', ! $isProduction)) {
            if (! $this->runShellCommand(['pnpm', 'run', 'build'])) {
                return Command::FAILURE;
            }
        }

        $this->info('=== Instalación completada ===');

        return Command::SUCCESS;
    }

    /**
     * Comprueba si ya existe una APP_KEY válida en configuración o en el archivo .env.
     */
    protected function hasConfiguredAppKey(): bool
    {
        if (filled(config('app.key'))) {
            return true;
        }

        $envPath = $this->laravel->environmentFilePath();
        if (! File::exists($envPath)) {
            return false;
        }

        return (bool) preg_match('/^APP_KEY=.+$/m', File::get($envPath));
    }

    /**
     * Ejecuta un comando del sistema mediante Symfony Process verificando el código de retorno.
     *
     * @param  list<string>  $command
     */
    protected function runShellCommand(array $command): bool
    {
        $process = new Process($command, base_path());
        $process->setTimeout(300);
        $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });

        if (! $process->isSuccessful()) {
            $this->error('✗ Error al ejecutar: '.implode(' ', $command));

            return false;
        }

        return true;
    }

    /**
     * Copia las imágenes de muestra al storage para que los seeders tengan imágenes reales.
     * Copia public/images/default/slides/ → storage/app/public/slides/
     */
    protected function copySeedImages(): void
    {
        $sourceSlidesDir = public_path('images/default/slides');
        $destSlidesDir = storage_path('app/public/slides');

        if (! is_dir($sourceSlidesDir)) {
            $this->warn('⚠ No se encontró el directorio de slides de muestra: '.$sourceSlidesDir);

            return;
        }

        File::ensureDirectoryExists($destSlidesDir);

        $copied = 0;
        foreach (File::files($sourceSlidesDir) as $file) {
            $dest = $destSlidesDir.DIRECTORY_SEPARATOR.$file->getFilename();
            if (! file_exists($dest)) {
                File::copy($file->getPathname(), $dest);
                $copied++;
            }
        }

        if ($copied > 0) {
            $this->info("✓ {$copied} imágenes de slides copiadas al storage");
        } else {
            $this->info('✓ Imágenes de slides ya presentes en storage');
        }
    }
}
