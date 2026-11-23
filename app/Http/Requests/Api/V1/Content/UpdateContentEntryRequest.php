<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

/**
 * FormRequest para actualizar una entrada existente vía PUT o PATCH /api/v1/content/{collection}/{slug}.
 */
class UpdateContentEntryRequest extends BaseContentEntryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->contractRules(
            isCreate: false,
            isPatch: $this->isMethod('PATCH'),
        );
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return $this->contractBodyParameters(
            isCreate: false,
            isPatch: $this->isMethod('PATCH'),
        );
    }
}
