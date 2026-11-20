<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $passwordHash = Hash::make('password');
        $verifiedAt = now();

        $seedUsers = [
            ['email' => 'admin@example.com', 'name' => 'Admin', 'role' => Role::SuperAdmin],
            ['email' => 'editor@example.com', 'name' => 'Editor', 'role' => Role::Admin],
            ['email' => 'maria@example.com', 'name' => 'María García', 'role' => Role::User],
            ['email' => 'carlos@example.com', 'name' => 'Carlos López', 'role' => Role::User],
            ['email' => 'ana@example.com', 'name' => 'Ana Martínez', 'role' => Role::User],
            ['email' => 'pedro@example.com', 'name' => 'Pedro Sánchez', 'role' => Role::User],
            ['email' => 'laura@example.com', 'name' => 'Laura Fernández', 'role' => Role::User],
            ['email' => 'diego@example.com', 'name' => 'Diego Rodríguez', 'role' => Role::User],
            ['email' => 'sofia@example.com', 'name' => 'Sofía Hernández', 'role' => Role::User],
            ['email' => 'miguel@example.com', 'name' => 'Miguel Torres', 'role' => Role::User],
            ['email' => 'elena@example.com', 'name' => 'Elena Ruiz', 'role' => Role::User],
            ['email' => 'javier@example.com', 'name' => 'Javier Moreno', 'role' => Role::User],
        ];

        foreach ($seedUsers as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);

            if (! $user->exists) {
                $user->forceFill([
                    'name' => $data['name'],
                    'password' => $passwordHash,
                    'role' => $data['role'],
                    'is_active' => true,
                    'email_verified_at' => $verifiedAt,
                ])->save();
            } elseif ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => $verifiedAt])->save();
            }
        }
    }
}
