<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * FormRequest para la actualización de contraseña del usuario autenticado.
 */
class UpdatePasswordRequest extends FormRequest
{
    /** @var string Bolsa de errores compatible con las vistas y tests de actualización */
    protected $errorBag = 'updatePassword';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para cambiar la contraseña actual.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'max:128', 'current_password'],
            'password' => ['required', 'string', 'max:128', Password::defaults(), 'confirmed'],
        ];
    }
}
