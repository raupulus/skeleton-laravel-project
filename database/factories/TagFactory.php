<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factoría para el modelo Tag.
 *
 * @extends Factory<Tag>
 */
class TagFactory extends Factory
{
    protected $model = Tag::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $word = fake()->unique()->word();

        return [
            'slug' => strtolower($word).'-'.fake()->unique()->numberBetween(1, 9999),
            'name' => ['es' => ucfirst($word), 'en' => ucfirst($word)],
            'description' => ['es' => fake()->sentence(), 'en' => fake()->sentence()],
            'is_active' => true,
        ];
    }

    /**
     * Estado activo.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => true,
        ]);
    }

    /**
     * Estado inactivo.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
