<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * Controlador base para la API REST v1 con helpers de respuesta homogénea.
 */
abstract class BaseApiController extends Controller
{
    /**
     * @param  array<string, mixed>  $meta
     */
    protected function respondOk(mixed $data = null, string $message = '', array $meta = [], int $status = 200): JsonResponse
    {
        return ApiResponse::ok($data, $message, $meta, $status);
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    protected function respondCreated(mixed $data = null, string $message = '', array $meta = []): JsonResponse
    {
        return ApiResponse::created($data, $message, $meta);
    }

    /**
     * @param  LengthAwarePaginator<int, mixed>  $paginator
     */
    protected function respondPaginated(LengthAwarePaginator $paginator, mixed $items = null, string $message = ''): JsonResponse
    {
        return ApiResponse::paginated($paginator, $items, $message);
    }

    protected function respondNoContent(): Response
    {
        return ApiResponse::noContent();
    }

    /**
     * @param  array<string, mixed>|null  $errors
     */
    protected function respondError(string $message, int $status = 400, ?array $errors = null): JsonResponse
    {
        return ApiResponse::error($message, $status, $errors);
    }
}
