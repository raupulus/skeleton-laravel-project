<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion\Handlers;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;

/**
 * Handler de ingesta API para la colección `blog` (alias `posts`) sobre el modelo Post.
 */
class PostIngestionHandler extends AbstractModelIngestionHandler
{
    public function key(): string
    {
        return 'blog';
    }

    public function label(): string
    {
        return 'Blog / Posts';
    }

    public function aliases(): array
    {
        return ['posts'];
    }

    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function publicUrl(Model $record): string
    {
        /** @var Post $record */
        return route('blog.show', $record->slug);
    }
}
