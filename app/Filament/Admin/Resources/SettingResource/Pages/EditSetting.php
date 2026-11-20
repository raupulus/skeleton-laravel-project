<?php

namespace App\Filament\Admin\Resources\SettingResource\Pages;

use App\Filament\Admin\Resources\SettingResource;
use App\Models\Setting;
use App\Services\SettingService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (): bool => $this->record instanceof Setting && in_array($this->record->key, SettingResource::PROTECTED_KEYS, true)),
        ];
    }

    protected function afterSave(): void
    {
        app(SettingService::class)->clearCache();
    }
}
