<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest para actualizar metadatos descriptivos (`alt`, `title`) de un archivo sin reescribir píxeles.
 */
class UpdateContentMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alt' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'alt' => [
                'description' => 'Nuevo texto alternativo accesible del archivo (máx. 255 caracteres; enviar `null` para limpiar).',
                'example' => 'Esquema de antena exterior actualizado',
            ],
            'title' => [
                'description' => 'Nuevo título descriptivo del archivo (máx. 255 caracteres; enviar `null` para limpiar).',
                'example' => 'Antena exterior 868 MHz',
            ],
        ];
    }
}
