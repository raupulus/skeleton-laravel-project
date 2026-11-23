<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enriquece la taxonomía de contenidos con jerarquía de categorías,
     * orden y marca principal en tablas pivot, tipo editorial en posts/páginas
     * y módulo transversal de etiquetas (`tags` y `taggables`).
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('id')
                ->constrained('categories')
                ->nullOnDelete()
                ->cascadeOnUpdate()
                ->comment('Categoría padre opcional para modelar subcategorías');
            $table->index('parent_id', 'idx_categories_parent_id');
        });

        Schema::table('category_post', function (Blueprint $table) {
            $table->boolean('is_primary')
                ->default(false)
                ->comment('Indica si es la categoría principal del post');
            $table->unsignedSmallInteger('position')
                ->default(0)
                ->comment('Posición u orden relativo de la categoría dentro del post');
            $table->index(['post_id', 'is_primary', 'position'], 'idx_category_post_order');
        });

        Schema::table('category_page', function (Blueprint $table) {
            $table->boolean('is_primary')
                ->default(false)
                ->comment('Indica si es la categoría principal de la página');
            $table->unsignedSmallInteger('position')
                ->default(0)
                ->comment('Posición u orden relativo de la categoría dentro de la página');
            $table->index(['page_id', 'is_primary', 'position'], 'idx_category_page_order');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('type', 64)
                ->nullable()
                ->after('slug')
                ->comment('Tipo editorial del post (p. ej. guide-novice, tech-news, marketing)');
            $table->index('type', 'idx_posts_type');
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->string('type', 64)
                ->nullable()
                ->after('slug')
                ->comment('Tipo editorial o funcional de la página');
            $table->index('type', 'idx_pages_type');
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->comment('Etiquetas transversales compartidas polimórficamente entre contenidos');
            $table->id()->comment('Identificador único de la etiqueta');
            $table->string('slug', 255)->comment('Slug URL único de la etiqueta');
            $table->jsonb('name')->comment('Nombre de la etiqueta (traducible: es, en)');
            $table->jsonb('description')->nullable()->comment('Descripción opcional de la etiqueta (traducible: es, en)');
            $table->boolean('is_active')->default(true)->comment('Indica si la etiqueta está activa');
            $table->timestamps();
            $table->softDeletes()->comment('Fecha de eliminación lógica');

            $table->index('is_active', 'idx_tags_is_active');
        });

        DB::statement('CREATE UNIQUE INDEX tags_slug_unique ON tags (slug) WHERE deleted_at IS NULL');

        Schema::create('taggables', function (Blueprint $table) {
            $table->comment('Tabla pivot polimórfica que vincula etiquetas con cualquier modelo de contenido');
            $table->id()->comment('Identificador único de la relación etiqueta-entidad');
            $table->foreignId('tag_id')
                ->constrained('tags')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
                ->comment('ID de la etiqueta');
            $table->string('taggable_type', 191)->comment('Clase del modelo etiquetado');
            $table->unsignedBigInteger('taggable_id')->comment('ID del registro etiquetado');
            $table->boolean('is_primary')
                ->default(false)
                ->comment('Indica si es la etiqueta principal de la entrada');
            $table->unsignedSmallInteger('position')
                ->default(0)
                ->comment('Orden relativo de la etiqueta dentro de la entrada');

            $table->unique(['tag_id', 'taggable_type', 'taggable_id'], 'uq_taggables_unique');
            $table->index(['taggable_type', 'taggable_id', 'is_primary', 'position'], 'idx_taggables_morph');
        });
    }

    /**
     * Revierte los cambios de taxonomía y etiquetas.
     */
    public function down(): void
    {
        Schema::dropIfExists('taggables');
        Schema::dropIfExists('tags');

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex('idx_pages_type');
            $table->dropColumn('type');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('idx_posts_type');
            $table->dropColumn('type');
        });

        Schema::table('category_page', function (Blueprint $table) {
            $table->dropIndex('idx_category_page_order');
            $table->dropColumn(['is_primary', 'position']);
        });

        Schema::table('category_post', function (Blueprint $table) {
            $table->dropIndex('idx_category_post_order');
            $table->dropColumn(['is_primary', 'position']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('idx_categories_parent_id');
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
