<?php

declare(strict_types=1);

namespace App\Services\ContentIngestion\Handlers;

use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

/**
 * Handler de ingesta API para la colección `pages` sobre el modelo Page.
 */
class PageIngestionHandler extends AbstractModelIngestionHandler
{
    public function key(): string
    {
        return 'pages';
    }

    public function label(): string
    {
        return 'Páginas estáticas/dinámicas';
    }

    public function aliases(): array
    {
        return [];
    }

    protected function modelClass(): string
    {
        return Page::class;
    }

    protected function publicUrl(Model $record): string
    {
        /** @var Page $record */
        return route('pages.show', $record->slug);
    }
}
