<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * Trait polimórfico para asociar etiquetas ordenadas y con marca principal (`is_primary`)
 * a cualquier modelo de contenido mediante la tabla pivot `taggables`.
 */
trait HasTags
{
    /**
     * Etiquetas asociadas polimórficamente ordenadas por principal y posición.
     *
     * @return MorphToMany<Tag, $this>
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable')
            ->withPivot(['is_primary', 'position'])
            ->orderByDesc('taggables.is_primary')
            ->orderBy('taggables.position');
    }
}
