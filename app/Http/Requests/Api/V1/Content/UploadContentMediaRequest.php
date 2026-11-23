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
        ];
    }
}
