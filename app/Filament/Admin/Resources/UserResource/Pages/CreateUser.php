<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Enums\Role;
use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * Asigna explícitamente role e is_active fuera de $fillable verificando privilegios.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $role = $data['role'] ?? Role::User->value;
        $isActive = (bool) ($data['is_active'] ?? true);
        unset($data['role'], $data['is_active']);

        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->isSuperAdmin()) {
            $role = Role::User->value;
        }

        $record = new (static::getModel())($data);
        $record->forceFill([
            'role' => $role,
            'is_active' => $isActive,
        ])->save();

        return $record;
    }
}
