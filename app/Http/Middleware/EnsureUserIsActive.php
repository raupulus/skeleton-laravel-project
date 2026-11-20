<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware para verificar que el usuario autenticado permanece activo.
 * Si un administrador desactiva o elimina su cuenta mientras tiene sesión o token activo,
 * se invalida inmediatamente el acceso devolviendo 403 o redirigiendo al login.
 */
class EnsureUserIsActive
{
    /**
     * Comprueba el estado activo del usuario autenticado.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && (! $user->is_active || $user->isDeleted())) {
            $token = method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;
            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }

            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => __('messages.account_deactivated'),
                ], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => __('messages.account_deactivated'),
            ]);
        }

        return $next($request);
    }
}
