<?php

use App\Services\ContentIngestion\Handlers\PageIngestionHandler;
use App\Services\ContentIngestion\Handlers\PostIngestionHandler;

return [
    /*
    |--------------------------------------------------------------------------
    | Política ante categorías desconocidas ('create' | 'ignore')
    |--------------------------------------------------------------------------
    */
    'unknown_categories_policy' => env('CONTENT_INGESTION_UNKNOWN_CATEGORIES', 'create'),

    /*
    |--------------------------------------------------------------------------
    | Política ante etiquetas desconocidas ('create' | 'ignore')
    |--------------------------------------------------------------------------
    */
    'unknown_tags_policy' => env('CONTENT_INGESTION_UNKNOWN_TAGS', 'create'),

    /*
    |--------------------------------------------------------------------------
    | Colecciones registradas para ingesta por API
    |--------------------------------------------------------------------------
    | Cada proyecto derivado puede registrar aquí nuevos handlers
    | (p. ej. 'projects' => ProjectIngestionHandler::class, 'news' => ...).
    */
    'collections' => [
        'blog' => PostIngestionHandler::class,
        'pages' => PageIngestionHandler::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Alias de colecciones
    |--------------------------------------------------------------------------
    */
    'aliases' => [
        'posts' => 'blog',
    ],
];
