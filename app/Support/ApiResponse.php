<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * Generador centralizado de respuestas JSON uniformes para la API v1.
 * Garantiza el sobre homogéneo {success, message, data, meta} (y errors en 422).
 */
class ApiResponse
{
    /**
     * Devuelve una respuesta JSON satisfactoria estándar.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function ok(
        mixed $data = null,
        string $message = '',
        array $meta = [],
        int $status = 200,
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta !== [] ? $meta : null,
        ], $status);
    }

    /**
     * Devuelve una respuesta HTTP 201 Created con el sobre estándar.
     *
     * @param  array<string, mixed>  $meta
     */
    public static function created(mixed $data = null, string $message = '', array $meta = []): JsonResponse
    {
        return self::ok(data: $data, message: $message, meta: $meta, status: 201);
    }

    /**
     * Devuelve una respuesta JSON paginada estándar con metadatos de paginación en meta.
     *
     * @param  LengthAwarePaginator<int, mixed>  $paginator
     */
    public static function paginated(
        LengthAwarePaginator $paginator,
        mixed $items = null,
        string $message = '',
    ): JsonResponse {
        return self::ok(
            data: $items ?? $paginator->items(),
            message: $message,
            meta: [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        );
    }

    /**
     * Devuelve una respuesta HTTP 204 No Content para eliminaciones exitosas.
     */
    public static function noContent(): Response
    {
        return response()->noContent();
    }

    /**
     * Devuelve una respuesta JSON de error con el sobre homogéneo de la API.
     *
     * @param  array<string, mixed>|null  $errors
     * @param  array<string, string>  $headers
     */
    public static function error(
        string $message,
        int $status = 400,
        ?array $errors = null,
        array $headers = [],
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
            'data' => null,
            'meta' => null,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status, $headers);
    }
}
