<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\TokenAbility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest para la creación de tokens de API personales.
 * Permite indicar nombre y alcances opcionales restringidos (nunca session ni *).
 */
class TokenCreateRequest extends FormRequest
{
    /**
     * Solo los usuarios autenticados pueden crear tokens (verificado por middleware).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación: nombre obligatorio y alcances acotados opcionales.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['string', Rule::in(TokenAbility::allowedPersonalValuesFor($this->user()))],
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('messages.validation_token_name_required'),
            'name.max' => __('messages.validation_token_name_max'),
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Nombre descriptivo identificativo del token personal (máx. 255 caracteres).',
                'example' => 'Cliente Móvil',
            ],
            'abilities' => [
                'description' => 'Lista opcional de alcances permitidos (`content:read`, `profile:read`; `content:write` solo para administradores activos).',
                'example' => ['content:read', 'profile:read'],
            ],
            'abilities.*' => [
                'description' => 'Alcance individual perteneciente a `TokenAbility::allowedPersonalValuesFor()`.',
                'example' => 'content:read',
            ],
        ];
    }
}
