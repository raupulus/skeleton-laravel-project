<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * API Resource para tokens de acceso personal (Sanctum).
 * Oculta metadatos internos de polimorfismo (tokenable_type, tokenable_id).
 *
 * @mixin PersonalAccessToken
 *
 * @property-read int $id
 * @property-read string $name
 * @property-read array<int, string> $abilities
 * @property-read Carbon|null $last_used_at
 * @property-read Carbon|null $expires_at
 * @property-read Carbon|null $created_at
 */
class TokenResource extends JsonResource
{
    /**
     * Transforma el token en un array seguro para la respuesta JSON.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'abilities' => $this->abilities,
            'last_used_at' => $this->last_used_at,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
        ];
    }
}
