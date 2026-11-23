<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\ContentEntryData;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Contrato que debe implementar cualquier manejador de colección
 * registrable en el sistema de ingesta de contenidos por API.
 */
interface ContentCollectionHandler
{
    /**
     * Clave canónica de la colección en la API (p. ej. 'blog', 'pages', 'projects').
     */
    public function key(): string;

    /**
     * Nombre legible de la colección para descubrimiento y documentación.
     */
    public function label(): string;

    /**
     * Alias aceptados además de la clave principal (p. ej. ['posts']).
     *
     * @return list<string>
     */
    public function aliases(): array;

    /**
     * Reglas de validación adicionales específicas del bloque `extra` o campos propios.
     *
     * @return array<string, mixed>
     */
    public function extraRules(bool $isPatch): array;

    /**
     * Busca una entrada existente por su slug (incluyendo borradores e inactivas).
     */
    public function findBySlug(string $slug): ?Model;

    /**
     * Lista de forma paginada las entradas de la colección (incluyendo borradores e inactivas).
     *
     * @param  array{status?: string|null, locale?: string|null, updated_since?: Carbon|null, q?: string|null, per_page?: int}  $filters
     * @return LengthAwarePaginator<int, Model>
     */
    public function paginate(array $filters): LengthAwarePaginator;

    /**
     * Serializa un resumen compacto de entrada para sincronización remota.
     *
     * @return array<string, mixed>
     */
    public function toSummaryArray(Model $record, Request $request): array;

    /**
     * Crea una nueva entrada a partir del DTO validado y devuelve el modelo cargado.
     */
    public function create(ContentEntryData $data, User $actor): Model;

    /**
     * Actualiza una entrada existente (PUT completo o PATCH parcial) para el idioma indicado.
     */
    public function update(Model $record, ContentEntryData $data, User $actor, bool $isPatch): Model;

    /**
     * Elimina lógicamente la entrada indicada.
     */
    public function delete(Model $record): void;

    /**
     * Serializa el modelo en la estructura normalizada del contrato de respuesta.
     *
     * @return array<string, mixed>
     */
    public function toResponseArray(Model $record, Request $request): array;
}
