<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\File;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Factoría para el modelo File.
 *
 * @extends Factory<File>
 */
class FileFactory extends Factory
{
    protected $model = File::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = strtolower((string) Str::ulid()).'.webp';

        return [
            'user_id' => User::factory(),
            'disk' => 'public',
            'module' => 'content',
            'path' => 'files/content/'.now()->format('Y/m'),
            'name' => $name,
            'original_name' => fake()->slug(2).'.webp',
            'mime_type' => 'image/webp',
            'extension' => 'webp',
            'sha256' => hash('sha256', $name),
            'size' => 1024,
            'width' => 1280,
            'height' => 720,
            'alt' => fake()->sentence(3),
            'title' => fake()->sentence(3),
            'is_private' => false,
        ];
    }

    /**
     * Estado de archivo privado almacenado en disco local.
     */
    public function private(): static
    {
        return $this->state(fn (array $attributes): array => [
            'disk' => 'local',
            'is_private' => true,
        ]);
    }
}
