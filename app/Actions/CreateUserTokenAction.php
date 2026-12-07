<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Laravel\Sanctum\NewAccessToken;

/**
 * Crea de forma atómica un token Sanctum para un usuario garantizando
 * la cuota máxima concurrente mediante bloqueo pesimista (lockForUpdate).
 */
class CreateUserTokenAction
{
    /** Número máximo de tokens activos permitidos por usuario. */
    public const DEFAULT_MAX_TOKENS = 20;

    /**
     * Purga tokens expirados del usuario, verifica la cuota dentro de una transacción
     * y genera el nuevo token de acceso personal.
     *
     * @param  list<string>  $abilities
     *
     * @throws InvalidArgumentException Si la lista de alcances está vacía.
     * @throws ValidationException Si se alcanza la cuota máxima de tokens activos.
     */
    public function execute(
        User $user,
        string $name,
        array $abilities,
        ?CarbonInterface $expiresAt = null,
        int $maxTokens = self::DEFAULT_MAX_TOKENS,
    ): NewAccessToken {
        if ($abilities === []) {
            throw new InvalidArgumentException('Token abilities list cannot be empty.');
        }

        return DB::transaction(static function () use ($user, $name, $abilities, $expiresAt, $maxTokens): NewAccessToken {
            /** @var User $lockedUser */
            $lockedUser = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Liberar primero tokens ya expirados antes de evaluar la cuota vigente
            $lockedUser->tokens()
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->delete();

            if ($lockedUser->tokens()->count() >= $maxTokens) {
                throw ValidationException::withMessages([
                    'name' => [__('messages.api_token_limit_reached', ['max' => $maxTokens])],
                ]);
            }

            return $lockedUser->createToken($name, $abilities, $expiresAt);
        });
    }
}
