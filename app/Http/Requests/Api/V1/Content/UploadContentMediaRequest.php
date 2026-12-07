<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

use App\Models\File;
use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest para la subida de archivos multimedia en el paso 1 del contrato de ingesta.
 */
class UploadContentMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza booleanos enviados como cadena ("true"/"false"/"1"/"0") en peticiones multipart/form-data.
     */
    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['is_private', 'deduplicate'] as $field) {
            if (! $this->has($field)) {
                continue;
            }

            $value = $this->input($field);
            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($parsed !== null) {
                $normalized[$field] = $parsed;
            }
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:'.(int) (File::MAX_FILE_SIZE / 1024),
                'mimetypes:'.implode(',', File::SAFE_MIMES),
            ],
            'module' => ['nullable', 'string', 'max:64', 'regex:/^[a-z0-9_-]+$/'],
            'alt' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'is_private' => ['nullable', 'boolean'],
            'deduplicate' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'file' => [
                'description' => 'Archivo binario (`multipart/form-data`, máx. 20 MB). Acepta JPEG, PNG, GIF, WebP, BMP, HEIC/HEIF/AVIF (Imagick) o PDF; las imágenes se optimizan a WebP sin EXIF y generan 5 miniaturas.',
            ],
            'module' => [
                'description' => 'Subcarpeta lógica de destino en `files` (`[a-z0-9_-]+`, máx. 64 caracteres). Por defecto `content`.',
                'example' => 'blog',
            ],
            'alt' => [
                'description' => 'Texto alternativo accesible de la imagen (máx. 255 caracteres).',
                'example' => 'Diagrama de antena LoRa',
            ],
            'title' => [
                'description' => 'Título descriptivo opcional del archivo (máx. 255 caracteres).',
                'example' => 'Esquema RF 868 MHz',
            ],
            'is_private' => [
                'description' => 'Si es `true`, almacena el archivo en el disco `local` privado protegido por `FilePolicy`. Por defecto `false`.',
                'example' => false,
            ],
            'deduplicate' => [
                'description' => 'Si es `true`, busca un `File` ya existente en el mismo `module` y privacidad con idéntico SHA-256 antes de almacenar uno nuevo (devuelve HTTP `200`). Por defecto `false`.',
                'example' => false,
            ],
        ];
    }
}
