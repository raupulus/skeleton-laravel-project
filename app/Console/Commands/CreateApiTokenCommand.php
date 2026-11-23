<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\CreateUserTokenAction;
use App\Enums\TokenAbility;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

/**
 * Comando Artisan para emitir tokens Sanctum personales desde consola,
 * validando el estado activo y los alcances permitidos para el rol del usuario.
 */
class CreateApiTokenCommand extends Command
{
    /** @var string */
    protected $signature = 'api:token:create
        {email : Correo electrónico del usuario propietario del token}
        {name : Nombre descriptivo del token}
        {--abilities=content:write : Lista separada por comas de alcances (content:read,profile:read,content:write)}
        {--expires-days= : Días hasta expiración opcional}';

    /** @var string */
    protected $description = 'Emite un token Sanctum personal respetando los permisos del rol del usuario';

    public function handle(CreateUserTokenAction $createUserTokenAction): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));
        $name = trim((string) $this->argument('name'));
        $rawAbilities = (string) $this->option('abilities');
        $expiresDays = $this->option('expires-days');

        if ($name === '') {
            $this->error('El nombre del token es obligatorio.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();
        if (! $user instanceof User) {
            $this->error("No existe ningún usuario con el correo {$email}.");

            return self::FAILURE;
        }

        if (! $user->is_active || $user->isDeleted()) {
            $this->error('El usuario está inactivo o eliminado y no puede emitir tokens.');

            return self::FAILURE;
        }

        $requested = array_values(array_unique(array_filter(array_map('trim', explode(',', $rawAbilities)))));
        if ($requested === []) {
            $this->error('Debes especificar al menos un alcance válido.');

            return self::FAILURE;
        }

        $allowed = TokenAbility::allowedPersonalValuesFor($user);
        $invalid = array_values(array_diff($requested, $allowed));
        if ($invalid !== []) {
            $this->error('Alcances no permitidos para este usuario: '.implode(', ', $invalid));

            return self::FAILURE;
        }

        $expiresAt = null;
        if ($expiresDays !== null && $expiresDays !== '') {
            $days = (int) $expiresDays;
            if ($days < 1) {
                $this->error('El parámetro --expires-days debe ser un entero positivo.');

                return self::FAILURE;
            }
            $expiresAt = now()->addDays($days);
        }

        try {
            $token = $createUserTokenAction->execute(
                user: $user,
                name: $name,
                abilities: $requested,
                expiresAt: $expiresAt,
            );
        } catch (ValidationException $e) {
            $this->error($e->validator->errors()->first() ?: 'No se pudo crear el token.');

            return self::FAILURE;
        }

        $this->info('Token creado correctamente. Cópialo ahora, no volverá a mostrarse:');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
