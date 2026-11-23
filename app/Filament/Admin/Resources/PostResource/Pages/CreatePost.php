<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\PostResource\Pages;

use App\Filament\Admin\Resources\PostResource;
use App\Filament\Concerns\SyncsCoverFileUpload;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use SyncsCoverFileUpload;

    protected static string $resource = PostResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->extractCoverFileFromFormData($data, 'content');
    }

    protected function afterCreate(): void
    {
        $this->syncPendingCoverFile($this->getRecord());
    }
}
