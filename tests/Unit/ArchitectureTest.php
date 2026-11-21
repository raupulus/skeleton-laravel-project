<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Knuckles\Scribe\Extracting\Strategies\Responses\ResponseCalls;
use ReflectionClass;
use RuntimeException;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Tests\TestCase;

/**
 * Tests de arquitectura y reglas de seguridad obligatorias de Skeleton Laravel Project.
 */
class ArchitectureTest extends TestCase
{
    /**
     * Prohíbe invocaciones directas a env() fuera del directorio config/.
     */
    public function test_no_env_calls_outside_config_directory(): void
    {
        $directories = [app_path(), base_path('routes')];
        $violations = [];

        foreach ($directories as $directory) {
            foreach (File::allFiles($directory) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $content = $file->getContents();
                if (preg_match('/(?<![a-zA-Z0-9_>])env\s*\(/', $content) === 1) {
                    $violations[] = $file->getRelativePathname();
                }
            }
        }

        $this->assertSame([], $violations, 'Se detectaron llamadas a env() fuera de config/: '.implode(', ', $violations));
    }

    /**
     * Prohíbe llamadas de depuración (dd, dump, var_dump, ray) en código de aplicación y vistas.
     */
    public function test_no_debug_calls_in_app_or_views(): void
    {
        $directories = [app_path(), resource_path('views')];
        $violations = [];

        foreach ($directories as $directory) {
            foreach (File::allFiles($directory) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $content = $file->getContents();
                if (preg_match('/(?<![a-zA-Z0-9_>])(?:dd|dump|var_dump|ray)\s*\(/', $content) === 1) {
                    $violations[] = $file->getRelativePathname();
                }
            }
        }

        $this->assertSame([], $violations, 'Se detectaron llamadas de depuración prohibidas: '.implode(', ', $violations));
    }

    /**
     * Garantiza que todos los controladores API v1 heredan de BaseApiController (envelope uniforme).
     */
    public function test_all_api_v1_controllers_extend_base_api_controller(): void
    {
        $controllerFiles = File::allFiles(app_path('Http/Controllers/Api/V1'));
        $this->assertNotEmpty($controllerFiles);

        foreach ($controllerFiles as $file) {
            $class = 'App\\Http\\Controllers\\Api\\V1\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname());
            $this->assertTrue(class_exists($class), "No se pudo resolver la clase {$class}");

            $reflection = new ReflectionClass($class);
            $this->assertTrue(
                $reflection->isSubclassOf(BaseApiController::class),
                "{$class} debe extender de BaseApiController."
            );
        }
    }

    /**
     * Garantiza que la caché bloquea la deserialización arbitraria de clases PHP.
     */
    public function test_cache_forbids_class_deserialization(): void
    {
        $this->assertFalse(config('cache.serializable_classes'));
    }

    /**
     * Garantiza que Scribe nunca realiza ResponseCalls contra la BD ni lee registros reales (databaseFirst).
     */
    public function test_scribe_is_hardened_against_live_database_data_leakage(): void
    {
        /** @var array<int, string> $modelsSource */
        $modelsSource = (array) config('scribe.examples.models_source', []);
        $this->assertNotContains('databaseFirst', $modelsSource, 'Scribe no debe usar databaseFirst.');
        $this->assertNotContains('factoryCreate', $modelsSource, 'Scribe no debe usar factoryCreate.');

        /** @var array<int, mixed> $responseStrategies */
        $responseStrategies = (array) config('scribe.strategies.responses', []);
        foreach ($responseStrategies as $strategy) {
            $strategyClass = is_array($strategy) ? ($strategy[0] ?? null) : $strategy;
            $this->assertNotSame(
                ResponseCalls::class,
                $strategyClass,
                'ResponseCalls debe permanecer desactivado en config/scribe.php.'
            );
        }

        $this->assertSame([], config('scribe.database_connections_to_transact', []));

        $deployScript = File::get(base_path('docs/deploys/deploy.sh'));
        $this->assertDoesNotMatchRegularExpression(
            '/^\s*php\s+artisan\s+scribe:generate\b/m',
            $deployScript,
            'docs/deploys/deploy.sh no debe ejecutar scribe:generate en producción.'
        );
    }

    /**
     * Verifica que el guard de AppServiceProvider bloquea scribe:generate en entorno de producción.
     */
    public function test_scribe_generate_command_is_blocked_in_production(): void
    {
        $previousEnv = $this->app['env'];

        try {
            $this->app['env'] = 'production';

            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('scribe:generate está bloqueado en producción');

            Event::dispatch(new CommandStarting('scribe:generate', new ArrayInput([]), new NullOutput));
        } finally {
            $this->app['env'] = $previousEnv;
        }
    }
}
