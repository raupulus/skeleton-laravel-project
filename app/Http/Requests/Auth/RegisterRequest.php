<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\NormalizesEmailInput;
use App\Models\User;
use App\Rules\Recaptcha;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * FormRequest para el registro web de nuevos usuarios.
 */
class RegisterRequest extends FormRequest
{
    use NormalizesEmailInput;

    /**
     * Cualquier visitante no autenticado puede registrarse.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para el formulario de registro.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class, 'email')->whereNull('deleted_at')],
            'password' => ['required', 'string', 'max:128', 'confirmed', Password::defaults()],
            'privacy' => ['required', 'accepted'],
            'g-recaptcha-response' => [new Recaptcha('register')],
        ];
    }

    /**
     * Mensajes de validación traducibles para consentimiento de privacidad.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'privacy.required' => __('messages.validation_privacy_required'),
            'privacy.accepted' => __('messages.validation_privacy_accepted'),
        ];
    }
}
