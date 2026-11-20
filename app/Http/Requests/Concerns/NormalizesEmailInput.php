<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

/**
 * Normaliza automáticamente el campo email (trim + minúsculas) antes de validar,
 * evitando falsos errores en clientes móviles o formularios con mayúsculas.
 */
trait NormalizesEmailInput
{
    /**
     * Normaliza la dirección de correo electrónico antes de ejecutar las reglas de validación.
     */
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge([
                'email' => mb_strtolower(trim($email)),
            ]);
        }
    }
}
