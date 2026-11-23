<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsActiveAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // La lista de proxies confiables se lee en tiempo de ejecución desde config/trustedproxy.php (compatible con config:cache)
        $middleware->trustHosts(at: fn (): array => array_values(array_filter([
            parse_url((string) config('app.url'), PHP_URL_HOST),
        ])));
        $middleware->authenticateSessions();
        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
            'admin.active' => EnsureUserIsActiveAdmin::class,
        ]);
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->appendToGroup('web', EnsureUserIsActive::class);
        $middleware->appendToGroup('api', EnsureUserIsActive::class);
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $isApiJson = static fn (Request $request): bool => $request->is('api/*') || $request->expectsJson();

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e): bool => $isApiJson($request)
        );

        $exceptions->render(static function (ValidationException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_validation_error'),
                status: $e->status,
                errors: $e->errors(),
            );
        });

        $exceptions->render(static function (AuthenticationException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_unauthenticated'),
                status: 401,
            );
        });

        $exceptions->render(static function (AuthorizationException|AccessDeniedHttpException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_forbidden'),
                status: 403,
            );
        });

        $exceptions->render(static function (ModelNotFoundException|NotFoundHttpException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_not_found'),
                status: 404,
            );
        });

        $exceptions->render(static function (MethodNotAllowedHttpException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_method_not_allowed'),
                status: 405,
                headers: $e->getHeaders(),
            );
        });

        $exceptions->render(static function (ThrottleRequestsException $e, Request $request) use ($isApiJson) {
            if (! $isApiJson($request)) {
                return null;
            }

            return ApiResponse::error(
                message: __('messages.api_too_many_requests'),
                status: 429,
                headers: $e->getHeaders(),
            );
        });
    })->create();
