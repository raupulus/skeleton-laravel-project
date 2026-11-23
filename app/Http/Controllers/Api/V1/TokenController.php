<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateUserTokenAction;
use App\Enums\TokenAbility;
use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Api\V1\TokenCreateRequest;
use App\Http\Resources\TokenResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

/**
 * Controlador para la gestión de tokens de API personales.
 * Cada usuario solo puede ver y gestionar sus propios tokens.
 *
 * @group Tokens de API
 *
 * @authenticated
 */
class TokenController extends BaseApiController
{
    /**
     * Número máximo de tokens activos permitidos por usuario.
     */
    public const MAX_TOKENS_PER_USER = CreateUserTokenAction::DEFAULT_MAX_TOKENS;

    /**
     * Lista todos los tokens de API del usuario autenticado.
     * Los tokens se ordenan del más reciente al más antiguo.
     *
     * @response 200 scenario="Listado de tokens del usuario" {"success":true,"message":"","data":[{"id":1,"name":"Integración móvil","abilities":["content:read"],"last_used_at":"2026-01-16T08:30:00.000000Z","expires_at":null,"created_at":"2026-01-15T10:00:00.000000Z"}],"meta":null}
     *
     * @param  Request  $request  La petición con el usuario autenticado
     * @return JsonResponse Colección de tokens del usuario
     */
    public function index(Request $request): JsonResponse
    {
        $tokens = $request->user()->tokens()->orderByDesc('created_at')->get();

        return $this->respondOk(TokenResource::collection($tokens)->resolve($request));
    }

    /**
     * Crea un nuevo token de API con alcances acotados para el usuario autenticado.
     * El token en texto plano solo se devuelve en esta respuesta, no se puede recuperar después.
     *
     * @response 201 scenario="Token creado" {"success":true,"message":"Token creado correctamente.","data":{"id":2,"name":"Integración externa","abilities":["content:read"],"token":"2|ejemploTokenPersonalSintetico"},"meta":null}
     * @response 422 scenario="Límite máximo de tokens alcanzado" {"success":false,"message":"Has alcanzado el límite máximo de 20 tokens activos.","errors":{"tokens":["Has alcanzado el límite máximo de 20 tokens activos."]}}
     *
     * @param  TokenCreateRequest  $request  Datos validados con el nombre y alcances del token
     * @param  CreateUserTokenAction  $createUserTokenAction  Acción atómica con control de cuota
     * @return JsonResponse Token creado con su valor en texto plano
     */
    public function store(TokenCreateRequest $request, CreateUserTokenAction $createUserTokenAction): JsonResponse
    {
        $validated = $request->validated();
        $allowedAbilities = TokenAbility::allowedPersonalValuesFor($request->user());
        $abilities = ! empty($validated['abilities']) && is_array($validated['abilities'])
            ? array_values(array_intersect($validated['abilities'], $allowedAbilities))
            : [TokenAbility::ContentRead->value];

        try {
            $token = $createUserTokenAction->execute(
                user: $request->user(),
                name: $validated['name'],
                abilities: $abilities,
                maxTokens: self::MAX_TOKENS_PER_USER,
            );
        } catch (ValidationException $e) {
            return $this->respondError(
                message: $e->validator->errors()->first() ?: __('messages.api_token_limit_reached', ['max' => self::MAX_TOKENS_PER_USER]),
                status: 422,
                errors: $e->errors(),
            );
        }

        return $this->respondCreated([
            'id' => $token->accessToken->getKey(),
            'name' => $validated['name'],
            'abilities' => $abilities,
            'token' => $token->plainTextToken,
        ], __('messages.api_token_created'));
    }

    /**
     * Elimina un token de API específico del usuario autenticado.
     * Devuelve 204 No Content si se eliminó o 404 si no pertenece al usuario.
     *
     * @urlParam tokenId int required Identificador numérico del token. Example: 2
     *
     * @response 204 scenario="Token eliminado" {}
     * @response 404 scenario="Token no encontrado" {"success":false,"message":"Token no encontrado.","data":null,"meta":null}
     *
     * @param  Request  $request  La petición con el usuario autenticado
     * @param  int  $tokenId  El ID del token a eliminar
     * @return JsonResponse|Response Respuesta vacía 204 o error 404
     */
    public function destroy(Request $request, int $tokenId): JsonResponse|Response
    {
        $token = $request->user()->tokens()->find($tokenId);

        if (! $token) {
            return $this->respondError(__('messages.api_token_not_found'), 404);
        }

        $token->delete();

        return $this->respondNoContent();
    }
}
