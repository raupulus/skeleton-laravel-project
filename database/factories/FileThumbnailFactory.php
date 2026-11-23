<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\File;
use App\Models\FileThumbnail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factoría para el modelo FileThumbnail.
 *
 * @extends Factory<FileThumbnail>
 */
class FileThumbnailFactory extends Factory
{
    protected $model = FileThumbnail::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'file_id' => File::factory(),
            'key' => 'normal',
            'disk' => 'public',
            'module' => 'content',
            'path' => 'files/content/'.now()->format('Y/m').'/640',
            'name' => fake()->lexify('??????????').'.webp',
            'mime_type' => 'image/webp',
            'width' => 640,
            'height' => 360,
            'size' => 512,
        ];
    }
}
