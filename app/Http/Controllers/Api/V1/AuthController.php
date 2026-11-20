<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateUserTokenAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Requests\Api\V1\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Controlador de autenticación para la API v1.
 * Gestiona registro, login, logout, perfil y recuperación de contraseña.
 *
 * @group Autenticación
 */
class AuthController extends Controller
{
    /**
     * Registra un nuevo usuario en la plataforma y devuelve su token de acceso.
     * Envía un email de bienvenida tras el registro exitoso.
     *
     * @unauthenticated
     *
     * @param  RegisterRequest  $request  Datos validados del registro
     * @param  EmailService  $emailService  Servicio para envío de emails
     * @return JsonResponse Usuario creado y token de acceso
     */
    public function register(RegisterRequest $request, EmailService $emailService, CreateUserTokenAction $createUserTokenAction): JsonResponse
    {
        $validated = $request->validated();

        [$user, $token] = DB::transaction(static function () use ($validated, $createUserTokenAction): array {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $token = $createUserTokenAction->execute($user, 'api-token')->plainTextToken;

            return [$user, $token];
        });

        event(new Registered($user));

        // Enviar email de bienvenida y registrarlo en sent_emails fuera de la transacción de BD
        $emailService->send(new WelcomeMail($user), $user->email, __('messages.mail_welcome_subject', ['app' => config('app.name')]));

        return response()->json([
            'message' => __('messages.api_registered'),
            'user' => new UserResource($user),
            'token' => $token,
        ], 201);
    }

    /**
     * Autentica al usuario con sus credenciales y devuelve un token de acceso.
     * Verifica también que el usuario esté activo en la plataforma.
     *
     * @unauthenticated
     *
     * @param  LoginRequest  $request  Credenciales de acceso validadas
     * @param  CreateUserTokenAction  $createUserTokenAction  Acción atómica de creación de tokens
     * @return JsonResponse Token de acceso o error de autenticación
     *
     * @throws ValidationException Si las credenciales son incorrectas
     */
    public function login(LoginRequest $request, CreateUserTokenAction $createUserTokenAction): JsonResponse
    {
        $validated = $request->validated();
        $normalizedEmail = mb_strtolower(trim($validated['email']));
        $throttleKey = Str::transliterate($normalizedEmail.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            event(new Lockout($request));
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => [__('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ])],
            ]);
        }

        // Buscar usuario por email normalizado
        $user = User::where('email', $normalizedEmail)->first();

        // Verificar existencia del usuario y validez de la contraseña
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);

        // Verificar que el usuario está activo en la plataforma
        if (! $user->is_active) {
            return response()->json(['message' => __('messages.account_deactivated')], 403);
        }

        $token = $createUserTokenAction->execute($user, 'api-token')->plainTextToken;

        return response()->json([
            'message' => __('messages.api_logged_in'),
            'user' => new UserResource($user),
            'token' => $token,
        ]);
    }

    /**
     * Revoca el token de acceso actual del usuario autenticado.
     *
     * @authenticated
     *
     * @param  Request  $request  La petición HTTP con el usuario autenticado
     * @return JsonResponse Confirmación de cierre de sesión
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => __('messages.api_logged_out')]);
    }

    /**
     * Devuelve los datos del usuario autenticado actualmente.
     *
     * @authenticated
     *
     * @param  Request  $request  La petición HTTP con el usuario autenticado
     * @return JsonResponse Datos del usuario autenticado
     */
    public function user(Request $request): JsonResponse
    {
        return response()->json(new UserResource($request->user()));
    }

    /**
     * Envía un enlace de restablecimiento de contraseña al email especificado.
     * Devuelve siempre una respuesta genérica 200 para evitar enumeración de usuarios (OWASP).
     *
     * @unauthenticated
     *
     * @param  ForgotPasswordRequest  $request  Email validado del usuario
     * @return JsonResponse Confirmación genérica de envío
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        // Enviar el enlace de restablecimiento si el usuario existe
        Password::sendResetLink($request->only('email'));

        return response()->json([
            'message' => __(Password::RESET_LINK_SENT),
        ]);
    }

    /**
     * Restablece la contraseña del usuario usando el token de restablecimiento.
     *
     * @unauthenticated
     *
     * @param  ResetPasswordRequest  $request  Datos validados del restablecimiento
     * @return JsonResponse Confirmación del restablecimiento o error
     *
     * @throws ValidationException Si el token es inválido o ha expirado
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        // Ejecutar el restablecimiento usando el broker de passwords de Laravel dentro de una transacción
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                DB::transaction(function () use ($user, $password): void {
                    // El cast 'hashed' en el modelo se encarga de hashear la contraseña
                    $user->forceFill([
                        'password' => $password,
                        'remember_token' => Str::random(60),
                    ])->save();

                    $user->tokens()->delete();
                });

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => __($status)]);
        }

        throw ValidationException::withMessages(['email' => [__($status)]]);
    }
}
