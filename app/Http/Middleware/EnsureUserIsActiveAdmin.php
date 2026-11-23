<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para exigir que el usuario autenticado sea un administrador
 * (admin o superadmin) activo y no eliminado lógicamente.
 */
class EnsureUserIsActiveAdmin
{
    /**
     * Comprueba el rol administrativo y estado activo del usuario autenticado.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isActiveAdmin()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponse::error(__('messages.api_forbidden'), 403);
            }

            abort(403, __('messages.api_forbidden'));
        }

        return $next($request);
    }
}
