<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Support\YouTubeUrl;
use App\Traits\BelongsToUser;
use App\Traits\CleansUpStorageFiles;
use App\Traits\HasFiles;
use App\Traits\HasSeo;
use App\Traits\HasSlug;
use App\Traits\HasStatus;
use App\Traits\HasTags;
use App\Traits\InvalidatesAdminDashboardCache;
use App\Traits\SanitizesHtmlContent;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

/**
 * Modelo de post del blog.
 * Soporta traducciones (es/en), estados (draft/published), categorías,
 * SEO fields y asignación automática de user_id al crear.
 *
 * @property int $id Identificador único del post
 * @property string $slug Slug único para URLs
 * @property string|null $type Tipo editorial opcional del post
 * @property string $title Título traducible en el idioma activo
 * @property string|array<int, array<string, mixed>>|null $content Contenido traducible o bloques modulares
 * @property string|null $excerpt Extracto traducible en el idioma activo
 * @property string|null $seo_title Título SEO traducible en el idioma activo
 * @property string|null $seo_description Descripción SEO traducible en el idioma activo
 * @property string|null $seo_keywords Palabras clave SEO traducibles en el idioma activo
 * @property string|null $image Ruta de la imagen principal
 * @property ContentStatus $status Estado (draft, published)
 * @property bool $is_active Si el post está activo
 * @property bool $featured Si el post está destacado
 * @property int|null $user_id ID del autor
 * @property Carbon|null $published_at Fecha de publicación
 * @property Carbon|null $created_at Fecha de creación
 * @property Carbon|null $updated_at Fecha de modificación
 * @property Carbon|null $deleted_at Fecha de eliminación lógica
 * @property string|null $youtube_url URL opcional de vídeo de YouTube
 * @property-read string|null $youtube_embed_url URL segura de inserción en YouTube (youtube-nocookie.com)
 * @property-read string|null $image_url URL pública dinámica de la imagen
 * @property-read User|null $user Autor del post
 * @property-read Collection<int, Category> $categories Categorías asignadas
 *
 * @method static \Illuminate\Database\Eloquent\Builder<Post> published() Filtra posts publicados
 * @method static \Illuminate\Database\Eloquent\Builder<Post> publishedAndActive() Filtra posts publicados, activos y vigentes
 * @method static \Illuminate\Database\Eloquent\Builder<Post> draft() Filtra posts en borrador
 */
class Post extends Model
{
    use BelongsToUser, CleansUpStorageFiles, HasFactory, HasFiles, HasSeo, HasSlug, HasStatus, HasTags, HasTranslations, InvalidatesAdminDashboardCache, SanitizesHtmlContent, SoftDeletes;

    /** @var array<string> Campos traducibles usando spatie/laravel-translatable */
    public array $translatable = ['title', 'content', 'excerpt', 'seo_title', 'seo_description', 'seo_keywords'];

    /** @var list<string> Campos asignables en masa */
    protected $fillable = [
        'slug', 'type', 'title', 'content', 'excerpt', 'image', 'youtube_url',
        'status', 'is_active', 'featured', 'user_id',
        'seo_title', 'seo_description', 'seo_keywords', 'published_at',
    ];

    /**
     * Definición de casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'featured' => 'boolean',
            'published_at' => 'datetime',
            'status' => ContentStatus::class,
        ];
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Devuelve la URL dinámica y pública de la imagen del post.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (mixed $value, array $attributes): ?string {
            if ($this->relationLoaded('files')) {
                $cover = $this->coverFile();
                if ($cover !== null) {
                    return $cover->url;
                }
            }

            return media_url($attributes['image'] ?? null);
        });
    }

    /**
     * Devuelve la URL segura de inserción (`youtube-nocookie.com`) si `youtube_url` es válida.
     *
     * @return Attribute<string|null, never>
     */
    protected function youtubeEmbedUrl(): Attribute
    {
        return Attribute::get(
            fn (mixed $value, array $attributes): ?string => YouTubeUrl::toEmbedUrl(
                is_string($attributes['youtube_url'] ?? null) ? $attributes['youtube_url'] : null
            )
        );
    }

    // =========================================================
    // RELACIONES
    // =========================================================

    /**
     * Relación muchos-a-muchos con categorías (tabla pivot category_post).
     *
     * @return BelongsToMany<Category, $this>
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withPivot(['is_primary', 'position'])
            ->orderByDesc('category_post.is_primary')
            ->orderBy('category_post.position');
    }
}
