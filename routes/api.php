<?php

use App\Enums\TokenAbility;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryApiController;
use App\Http\Controllers\Api\V1\ContentIngestionApiController;
use App\Http\Controllers\Api\V1\ContentMediaApiController;
use App\Http\Controllers\Api\V1\PageApiController;
use App\Http\Controllers\Api\V1\PostApiController;
use App\Http\Controllers\Api\V1\TagApiController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // --- Autenticación (con rate limiting para prevenir fuerza bruta) ---
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('api.v1.auth.register');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('api.v1.auth.login');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
            ->middleware('throttle:3,1')
            ->name('api.v1.auth.forgot-password');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])
            ->middleware('throttle:5,1')
            ->name('api.v1.auth.reset-password');
        Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
            Route::get('/user', [AuthController::class, 'user'])
                ->middleware('ability:'.TokenAbility::Session->value.','.TokenAbility::ProfileRead->value)
                ->name('api.v1.auth.user');
        });
    });

    // --- Posts (público, con rate limiting) ---
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/posts', [PostApiController::class, 'index'])->name('api.v1.posts.index');
        Route::get('/posts/{slug}', [PostApiController::class, 'show'])->name('api.v1.posts.show');

        // --- Páginas (público) ---
        Route::get('/pages', [PageApiController::class, 'index'])->name('api.v1.pages.index');
        Route::get('/pages/{slug}', [PageApiController::class, 'show'])->name('api.v1.pages.show');

        // --- Categorías (público) ---
        Route::get('/categories', [CategoryApiController::class, 'index'])->name('api.v1.categories.index');
        Route::get('/categories/{slug}', [CategoryApiController::class, 'show'])->name('api.v1.categories.show');

        // --- Etiquetas (público) ---
        Route::get('/tags', [TagApiController::class, 'index'])->name('api.v1.tags.index');
        Route::get('/tags/{slug}', [TagApiController::class, 'show'])->name('api.v1.tags.show');
    });

    // --- Tokens de API (requiere token de sesión y rate limiting) ---
    Route::middleware(['auth:sanctum', 'ability:'.TokenAbility::Session->value, 'throttle:20,1'])
        ->prefix('user/tokens')
        ->group(function () {
            Route::get('/', [TokenController::class, 'index'])->name('api.v1.tokens.index');
            Route::post('/', [TokenController::class, 'store'])->name('api.v1.tokens.store');
            Route::delete('/{tokenId}', [TokenController::class, 'destroy'])
                ->whereNumber('tokenId')
                ->name('api.v1.tokens.destroy');
        });

    // --- Ingesta y sincronización de contenidos (requiere content:write y administrador activo) ---
    Route::middleware(['auth:sanctum', 'ability:'.TokenAbility::ContentWrite->value, 'admin.active', 'throttle:60,1,content-api'])
        ->prefix('content')
        ->group(function () {
            Route::get('/collections', [ContentIngestionApiController::class, 'collections'])
                ->name('api.v1.content.collections');

            Route::post('/media', [ContentMediaApiController::class, 'store'])
                ->middleware('throttle:30,1,content-media')
                ->name('api.v1.content.media.store');

            Route::get('/media/{file}', [ContentMediaApiController::class, 'show'])
                ->whereNumber('file')
                ->name('api.v1.content.media.show');

            Route::patch('/media/{file}', [ContentMediaApiController::class, 'update'])
                ->whereNumber('file')
                ->middleware('throttle:30,1,content-media')
                ->name('api.v1.content.media.update');

            Route::post('/media/{file}/replace', [ContentMediaApiController::class, 'replace'])
                ->whereNumber('file')
                ->middleware('throttle:30,1,content-media')
                ->name('api.v1.content.media.replace');

            Route::delete('/media/{file}', [ContentMediaApiController::class, 'destroy'])
                ->whereNumber('file')
                ->middleware('throttle:30,1,content-media')
                ->name('api.v1.content.media.destroy');

            $collectionPattern = '(?!(?:collections|media)(?:/|$))[a-z0-9_-]+';

            Route::get('/{collection}', [ContentIngestionApiController::class, 'index'])
                ->where('collection', $collectionPattern)
                ->name('api.v1.content.index');

            Route::get('/{collection}/{slug}', [ContentIngestionApiController::class, 'show'])
                ->where('collection', $collectionPattern)
                ->where('slug', '[a-z0-9-]+')
                ->name('api.v1.content.show');

            Route::post('/{collection}', [ContentIngestionApiController::class, 'store'])
                ->where('collection', $collectionPattern)
                ->name('api.v1.content.store');

            Route::put('/{collection}/{slug}', [ContentIngestionApiController::class, 'update'])
                ->where('collection', $collectionPattern)
                ->where('slug', '[a-z0-9-]+')
                ->name('api.v1.content.update');

            Route::patch('/{collection}/{slug}', [ContentIngestionApiController::class, 'update'])
                ->where('collection', $collectionPattern)
                ->where('slug', '[a-z0-9-]+')
                ->name('api.v1.content.patch');

            Route::delete('/{collection}/{slug}', [ContentIngestionApiController::class, 'destroy'])
                ->where('collection', $collectionPattern)
                ->where('slug', '[a-z0-9-]+')
                ->name('api.v1.content.destroy');
        });
});
