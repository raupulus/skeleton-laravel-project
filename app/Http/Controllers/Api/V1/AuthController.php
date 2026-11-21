<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateUserTokenAction;
use App\Enums\TokenAbility;
use App\Http\Controllers\Api\BaseApiController;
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
class AuthController extends BaseApiController
{
    /**
     * Registra un nuevo usuario en la plataforma y devuelve su token de acceso.
     * Envía un email de bienvenida tras el registro exitoso.
     *
     * @unauthenticated
     *
     * @response 201 scenario="Registro completado" {"success":true,"message":"Usuario registrado correctamente.","data":{"user":{"id":1,"name":"Usuario Ejemplo","email":"usuario@example.com","email_verified_at":null,"avatar":null,"avatar_url":null,"created_at":"2026-01-15T10:00:00.000000Z"},"token":"1|ejemploTokenSanctumSintetico"},"meta":null}
     * @response 422 scenario="Error de validación" {"success":false,"message":"Los datos proporcionados no son válidos.","errors":{"email":["El campo email ya ha sido registrado."]}}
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

            $token = $createUserTokenAction->execute(
                user: $user,
                name: 'api-token',
                abilities: [TokenAbility::Session->value],
            )->plainTextToken;

            return [$user, $token];
        });

        event(new Registered($user));

        // Enviar email de bienvenida y registrarlo en sent_emails fuera de la transacción de BD
        $emailService->send(new WelcomeMail($user), $user->email, __('messages.mail_welcome_subject', ['app' => config('app.name')]));

        return $this->respondCreated([
            'user' => (new UserResource($user))->resolve($request),
            'token' => $token,
        ], __('messages.api_registered'));
    }

    /**
     * Autentica al usuario con sus credenciales y devuelve un token de sesión.
     * Evita revelar si la cuenta existe o está desactivada devolviendo el mismo error genérico.
     *
     * @unauthenticated
     *
     * @response 200 scenario="Sesión iniciada" {"success":true,"message":"Sesión iniciada correctamente.","data":{"user":{"id":1,"name":"Usuario Ejemplo","email":"usuario@example.com","email_verified_at":"2026-01-15T10:05:00.000000Z","avatar":null,"avatar_url":null,"created_at":"2026-01-15T10:00:00.000000Z"},"token":"2|ejemploTokenSanctumSintetico"},"meta":null}
     * @response 422 scenario="Credenciales inválidas" {"success":false,"message":"Estas credenciales no coinciden con nuestros registros.","errors":{"email":["Estas credenciales no coinciden con nuestros registros."]}}
     *
     * @param  LoginRequest  $request  Credenciales de acceso validadas
     * @param  CreateUserTokenAction  $createUserTokenAction  Acción atómica de creación de tokens
     * @return JsonResponse Token de acceso o error de autenticación
     *
     * @throws ValidationException Si las credenciales son incorrectas o la cuenta está inactiva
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

        // Buscar usuario activo por email normalizado manteniendo tiempo constante ante cuentas inexistentes o inactivas
        $user = User::where('email', $normalizedEmail)->first();
        $passwordHash = $user?->password ?: '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $passwordMatches = Hash::check($validated['password'], $passwordHash);

        if (! $user || ! $user->is_active || ! $passwordMatches) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);

        $token = $createUserTokenAction->execute(
            user: $user,
            name: 'api-token',
            abilities: [TokenAbility::Session->value],
        )->plainTextToken;

        return $this->respondOk([
            'user' => (new UserResource($user))->resolve($request),
            'token' => $token,
        ], __('messages.api_logged_in'));
    }

    /**
     * Revoca el token de acceso actual del usuario autenticado.
     *
     * @authenticated
     *
     * @response 200 scenario="Sesión cerrada" {"success":true,"message":"Sesión cerrada correctamente.","data":null,"meta":null}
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

        return $this->respondOk(null, __('messages.api_logged_out'));
    }

    /**
     * Devuelve los datos del usuario autenticado actualmente.
     *
     * @authenticated
     *
     * @response 200 scenario="Perfil del usuario" {"success":true,"message":"","data":{"id":1,"name":"Usuario Ejemplo","email":"usuario@example.com","email_verified_at":"2026-01-15T10:05:00.000000Z","avatar":null,"avatar_url":null,"created_at":"2026-01-15T10:00:00.000000Z"},"meta":null}
     *
     * @param  Request  $request  La petición HTTP con el usuario autenticado
     * @return JsonResponse Datos del usuario autenticado
     */
    public function user(Request $request): JsonResponse
    {
        return $this->respondOk((new UserResource($request->user()))->resolve($request));
    }

    /**
     * Envía un enlace de restablecimiento de contraseña al email especificado.
     * Devuelve siempre una respuesta genérica 200 para evitar enumeración de usuarios (OWASP).
     *
     * @unauthenticated
     *
     * @response 200 scenario="Enlace enviado" {"success":true,"message":"Te hemos enviado por correo electrónico el enlace para restablecer tu contraseña.","data":null,"meta":null}
     *
     * @param  ForgotPasswordRequest  $request  Email validado del usuario
     * @return JsonResponse Confirmación genérica de envío
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        Password::sendResetLink($request->only('email'));

        return $this->respondOk(null, __(Password::RESET_LINK_SENT));
    }

    /**
     * Restablece la contraseña del usuario usando el token de restablecimiento.
     *
     * @unauthenticated
     *
     * @response 200 scenario="Contraseña restablecida" {"success":true,"message":"Tu contraseña ha sido restablecida.","data":null,"meta":null}
     * @response 422 scenario="Token inválido o expirado" {"success":false,"message":"El token de restablecimiento de contraseña no es válido.","errors":{"email":["El token de restablecimiento de contraseña no es válido."]}}
     *
     * @param  ResetPasswordRequest  $request  Datos validados del restablecimiento
     * @return JsonResponse Confirmación del restablecimiento o error
     *
     * @throws ValidationException Si el token es inválido o ha expirado
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                DB::transaction(function () use ($user, $password): void {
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
            return $this->respondOk(null, __($status));
        }

        throw ValidationException::withMessages(['email' => [__($status)]]);
    }
}
