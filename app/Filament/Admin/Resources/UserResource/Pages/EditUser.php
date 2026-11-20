<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }

    /**
     * Actualiza explícitamente role e is_active fuera de $fillable respetando límites de rol.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $role = $data['role'] ?? $record->getAttribute('role');
        $isActive = array_key_exists('is_active', $data) ? (bool) $data['is_active'] : (bool) $record->getAttribute('is_active');
        unset($data['role'], $data['is_active']);

        $record->fill($data);

        $actor = auth()->user();
        if ($actor instanceof User && $actor->isSuperAdmin()) {
            $record->forceFill([
                'role' => $role,
                'is_active' => $isActive,
            ]);
        } else {
            $record->forceFill([
                'is_active' => $isActive,
            ]);
        }

        $record->save();

        return $record;
    }
}
