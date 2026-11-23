<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1\Content;

/**
 * FormRequest para crear una nueva entrada de contenido vía POST /api/v1/content/{collection}.
 */
class StoreContentEntryRequest extends BaseContentEntryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->contractRules(isCreate: true, isPatch: false);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function bodyParameters(): array
    {
        return $this->contractBodyParameters(isCreate: true, isPatch: false);
    }
}
