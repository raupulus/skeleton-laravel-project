<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasSlug;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

/**
 * Modelo de etiqueta transversal compartida polimórficamente entre posts, páginas y derivados.
 *
 * @property int $id Identificador único
 * @property string $slug Slug único para URLs
 * @property string $name Nombre traducible en el idioma activo
 * @property string|null $description Descripción traducible en el idioma activo
 * @property bool $is_active Si la etiqueta está activa
 * @property Carbon|null $created_at Fecha de creación
 * @property Carbon|null $updated_at Fecha de actualización
 * @property Carbon|null $deleted_at Fecha de eliminación lógica
 * @property-read Collection<int, Post> $posts Posts etiquetados
 * @property-read Collection<int, Page> $pages Páginas etiquetadas
 *
 * @method static Builder<Tag> active() Filtra etiquetas activas
 */
class Tag extends Model
{
    use HasFactory, HasSlug, HasTranslations, SoftDeletes;

    /** @var array<string> Campos traducibles usando spatie/laravel-translatable */
    public array $translatable = ['name', 'description'];

    /** @var list<string> Campos asignables en masa */
    protected $fillable = ['slug', 'name', 'description', 'is_active'];

    /**
     * Invalida el versionado de caché pública de etiquetas al guardar, borrar o restaurar.
     */
    protected static function booted(): void
    {
        $bumpCacheVersion = static function (): void {
            $current = (int) Cache::get('tags_cache_version', 1);
            Cache::forever('tags_cache_version', $current + 1);
        };

        static::saved($bumpCacheVersion);
        static::deleted($bumpCacheVersion);
        static::restored($bumpCacheVersion);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Define el campo fuente para generar el slug.
     */
    protected function getSlugSource(): mixed
    {
        return $this->name;
    }

    /**
     * Scope para filtrar únicamente etiquetas activas.
     *
     * @param  Builder<Tag>  $query
     * @return Builder<Tag>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Posts asociados polimórficamente a esta etiqueta.
     *
     * @return MorphToMany<Post, $this>
     */
    public function posts(): MorphToMany
    {
        return $this->morphedByMany(Post::class, 'taggable')
            ->withPivot(['is_primary', 'position']);
    }

    /**
     * Páginas asociadas polimórficamente a esta etiqueta.
     *
     * @return MorphToMany<Page, $this>
     */
    public function pages(): MorphToMany
    {
        return $this->morphedByMany(Page::class, 'taggable')
            ->withPivot(['is_primary', 'position']);
    }
}
