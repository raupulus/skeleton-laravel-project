<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade la columna opcional `youtube_url` a `posts` y `pages`
     * para incrustar un vídeo de YouTube asociado a cada entrada.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('youtube_url', 255)
                ->nullable()
                ->after('image')
                ->comment('URL opcional de vídeo de YouTube asociado al post');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->string('youtube_url', 255)
                ->nullable()
                ->after('image')
                ->comment('URL opcional de vídeo de YouTube asociado a la página');
        });
    }

    /**
     * Revierte la columna `youtube_url` de `posts` y `pages`.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('youtube_url');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('youtube_url');
        });
    }
};
