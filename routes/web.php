<?php

use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\FileController;
use App\Http\Controllers\Web\FileThumbnailController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LanguageController;
use App\Http\Controllers\Web\LogDownloadController;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\PostController;
use App\Http\Controllers\Web\RobotsController;
use App\Http\Controllers\Web\StaticPageController;
use Illuminate\Support\Facades\Route;

// --- Página principal ---
Route::get('/', [HomeController::class, 'index'])->name('home');

// --- Blog ---
Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [PostController::class, 'show'])->name('blog.show');

// --- Páginas dinámicas ---
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');

// --- Contacto ---
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:10,1')
    ->name('contact.send');

// --- Páginas estáticas y legales ---
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
Route::get('/cookies', [StaticPageController::class, 'cookies'])->name('cookies');
Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');

// --- Robots.txt dinámico ---
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

// --- Cambio de idioma ---
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// --- Descarga de logs (solo admin) ---
Route::get('/admin/logs/download/{filename}', [LogDownloadController::class, 'download'])
    ->where('filename', '[A-Za-z0-9._-]+\.log')
    ->middleware(['auth', 'throttle:20,1'])
    ->name('admin.logs.download');

// --- Archivos gestionados (públicos, privados con autorización y miniaturas) ---
Route::prefix('file')->group(function () {
    Route::get('/get/{module}/{id}/{slug?}', [FileController::class, 'get'])
        ->where('module', '[a-z0-9_-]+')
        ->whereNumber('id')
        ->name('file.get');

    Route::get('/download/{module}/{id}/{slug?}', [FileController::class, 'download'])
        ->where('module', '[a-z0-9_-]+')
        ->whereNumber('id')
        ->name('file.download');

    Route::get('/resize/{module}/{id}/{width}/{slug?}', [FileController::class, 'resizeAndGet'])
        ->where('module', '[a-z0-9_-]+')
        ->whereNumber(['id', 'width'])
        ->middleware('throttle:60,1')
        ->name('file.resize');

    Route::get('/thumbnail/get/{module}/{id}/{slug?}', [FileThumbnailController::class, 'get'])
        ->where('module', '[a-z0-9_-]+')
        ->whereNumber('id')
        ->name('file.thumbnail.get');

    Route::delete('/{id}', [FileController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware(['auth', 'throttle:30,1'])
        ->name('file.destroy');
});

// --- Autenticación (Breeze) ---
require __DIR__.'/auth.php';
