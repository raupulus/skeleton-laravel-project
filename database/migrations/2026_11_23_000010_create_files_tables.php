<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea las tablas del módulo polimórfico de archivos y miniaturas.
     */
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->comment('Archivos e imágenes gestionados por la plataforma con soporte público/privado y miniaturas');
            $table->id()->comment('Identificador único del archivo');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate()
                ->comment('Usuario propietario o que subió el archivo');
            $table->string('disk', 32)->default('public')->comment('Disco de almacenamiento Laravel (public o local)');
            $table->string('module', 64)->default('content')->comment('Módulo funcional asociado al archivo');
            $table->string('path', 255)->comment('Subdirectorio relativo dentro del disco');
            $table->string('name', 255)->comment('Nombre interno único del archivo almacenado');
            $table->string('original_name', 255)->nullable()->comment('Nombre original del archivo al subirse');
            $table->string('mime_type', 127)->comment('Tipo MIME real detectado en servidor');
            $table->string('extension', 16)->default('')->comment('Extensión normalizada del archivo');
            $table->string('sha256', 64)->nullable()->comment('Hash SHA-256 del contenido binario almacenado');
            $table->unsignedBigInteger('size')->default(0)->comment('Tamaño del archivo en bytes');
            $table->unsignedInteger('width')->nullable()->comment('Ancho en píxeles si es imagen');
            $table->unsignedInteger('height')->nullable()->comment('Alto en píxeles si es imagen');
            $table->string('alt', 255)->nullable()->comment('Texto alternativo para accesibilidad y SEO');
            $table->string('title', 255)->nullable()->comment('Título descriptivo del archivo');
            $table->boolean('is_private')->default(false)->comment('Indica si el acceso al archivo está restringido al propietario o administradores');
            $table->timestamps();

            $table->index(['module', 'id'], 'idx_files_module_id');
            $table->index('user_id', 'idx_files_user_id');
            $table->index('is_private', 'idx_files_is_private');
            $table->index('sha256', 'idx_files_sha256');
        });

        Schema::create('file_thumbnails', function (Blueprint $table) {
            $table->comment('Miniaturas WebP pre-generadas para imágenes de la tabla files');
            $table->id()->comment('Identificador único de la miniatura');
            $table->foreignId('file_id')
                ->constrained('files')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
                ->comment('Archivo padre al que pertenece la miniatura');
            $table->string('key', 32)->comment('Clave del tamaño (micro, small, medium, normal, large)');
            $table->string('disk', 32)->default('public')->comment('Disco de almacenamiento donde reside la miniatura');
            $table->string('module', 64)->default('content')->comment('Módulo heredado del archivo padre');
            $table->string('path', 255)->comment('Subdirectorio relativo de la miniatura dentro del disco');
            $table->string('name', 255)->comment('Nombre de archivo de la miniatura');
            $table->string('mime_type', 127)->default('image/webp')->comment('Tipo MIME de la miniatura');
            $table->unsignedInteger('width')->default(0)->comment('Ancho en píxeles de la miniatura');
            $table->unsignedInteger('height')->default(0)->comment('Alto en píxeles de la miniatura');
            $table->unsignedBigInteger('size')->default(0)->comment('Tamaño en bytes de la miniatura');
            $table->timestamps();

            $table->unique(['file_id', 'key'], 'uq_file_thumbnails_file_key');
            $table->index(['module', 'id'], 'idx_file_thumbnails_module_id');
        });

        Schema::create('fileables', function (Blueprint $table) {
            $table->comment('Tabla pivot polimórfica que vincula archivos con modelos de contenido');
            $table->id()->comment('Identificador único de la relación archivo-entidad');
            $table->foreignId('file_id')
                ->constrained('files')
                ->cascadeOnDelete()
                ->cascadeOnUpdate()
                ->comment('Archivo vinculado');
            $table->string('fileable_type', 191)->comment('Clase del modelo propietario (Post, Page, etc.)');
            $table->unsignedBigInteger('fileable_id')->comment('Identificador del registro propietario');
            $table->string('role', 32)->default('gallery')->comment('Rol del archivo: cover, gallery, inline, attachment');
            $table->unsignedSmallInteger('position')->default(0)->comment('Orden relativo dentro de su rol');
            $table->string('alt', 255)->nullable()->comment('Texto alternativo específico para esta aparición');
            $table->string('caption', 500)->nullable()->comment('Pie de foto o descripción contextual');
            $table->timestamps();

            $table->index(['fileable_type', 'fileable_id', 'role', 'position'], 'idx_fileables_morph');
            $table->unique(['file_id', 'fileable_type', 'fileable_id', 'role'], 'uq_fileables_unique');
        });
    }

    /**
     * Elimina las tablas del módulo de archivos.
     */
    public function down(): void
    {
        Schema::dropIfExists('fileables');
        Schema::dropIfExists('file_thumbnails');
        Schema::dropIfExists('files');
    }
};
