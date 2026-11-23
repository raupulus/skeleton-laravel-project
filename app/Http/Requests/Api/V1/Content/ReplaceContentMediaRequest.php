<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

use App\Models\File;
use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest para sustituir la imagen de un registro `File` existente manteniendo su ID y URLs.
 */
class ReplaceContentMediaRequest extends FormRequest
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
            'file' => [
                'required',
                'file',
                'max:'.(int) (File::MAX_FILE_SIZE / 1024),
                'mimetypes:'.implode(',', array_merge(File::WEBP_CONVERTIBLE_MIMES, File::IMAGICK_ONLY_MIMES)),
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return [
            'file' => [
                'description' => 'Nueva imagen binaria (`multipart/form-data`, máx. 20 MB; JPEG, PNG, WebP, BMP o HEIC/HEIF/AVIF vía Imagick) que sustituirá a los archivos físicos manteniendo el mismo `id` y URLs.',
            ],
        ];
    }
}
