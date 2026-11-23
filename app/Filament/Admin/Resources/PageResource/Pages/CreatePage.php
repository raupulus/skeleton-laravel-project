<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\PageResource\Pages;

use App\Filament\Admin\Resources\PageResource;
use App\Filament\Concerns\SyncsCoverFileUpload;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    use SyncsCoverFileUpload;

    protected static string $resource = PageResource::class;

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
