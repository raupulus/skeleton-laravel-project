<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

/**
 * Seeder idempotente de etiquetas iniciales de muestra.
 */
class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            [
                'slug' => 'laravel',
                'name' => ['es' => 'Laravel', 'en' => 'Laravel'],
                'description' => ['es' => 'Ecosistema y buenas prácticas en Laravel.', 'en' => 'Laravel ecosystem and best practices.'],
                'is_active' => true,
            ],
            [
                'slug' => 'api-rest',
                'name' => ['es' => 'API REST', 'en' => 'REST API'],
                'description' => ['es' => 'Integraciones, contratos y endpoints RESTful.', 'en' => 'Integrations, contracts and RESTful endpoints.'],
                'is_active' => true,
            ],
            [
                'slug' => 'markdown',
                'name' => ['es' => 'Markdown', 'en' => 'Markdown'],
                'description' => ['es' => 'Redacción estructurada y portátil en Markdown.', 'en' => 'Structured and portable Markdown writing.'],
                'is_active' => true,
            ],
            [
                'slug' => 'postgresql',
                'name' => ['es' => 'PostgreSQL', 'en' => 'PostgreSQL'],
                'description' => ['es' => 'Modelado relacional y JSONB sobre PostgreSQL.', 'en' => 'Relational modeling and JSONB on PostgreSQL.'],
                'is_active' => true,
            ],
        ];

        foreach ($tags as $tag) {
            Tag::query()->firstOrCreate(['slug' => $tag['slug']], $tag);
        }
    }
}
