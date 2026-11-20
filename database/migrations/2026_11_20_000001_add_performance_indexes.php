<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea los índices compuestos y parciales en PostgreSQL para acelerar
     * consultas frecuentes del panel admin, API, tokens y unicidad de email.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX idx_sent_emails_status_created_at_desc ON sent_emails (status, created_at DESC)');
            DB::statement('CREATE INDEX idx_pat_tokenable_created_at_desc ON personal_access_tokens (tokenable_type, tokenable_id, created_at DESC)');
            DB::statement('CREATE INDEX idx_pages_status_active_published_desc ON pages (status, is_active, published_at DESC)');
            DB::statement('CREATE INDEX idx_settings_group_order ON settings ("group", "order")');
            DB::statement('CREATE UNIQUE INDEX users_email_lower_unique ON users (LOWER(email)) WHERE deleted_at IS NULL');

            return;
        }

        Schema::table('sent_emails', function (Blueprint $table): void {
            $table->index(['status', 'created_at'], 'idx_sent_emails_status_created_at_desc');
        });
        Schema::table('personal_access_tokens', function (Blueprint $table): void {
            $table->index(['tokenable_type', 'tokenable_id', 'created_at'], 'idx_pat_tokenable_created_at_desc');
        });
        Schema::table('pages', function (Blueprint $table): void {
            $table->index(['status', 'is_active', 'published_at'], 'idx_pages_status_active_published_desc');
        });
        Schema::table('settings', function (Blueprint $table): void {
            $table->index(['group', 'order'], 'idx_settings_group_order');
        });
    }

    /**
     * Revierte los índices compuestos y el índice único parcial creados en up().
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_email_lower_unique');
            DB::statement('DROP INDEX IF EXISTS idx_settings_group_order');
            DB::statement('DROP INDEX IF EXISTS idx_pages_status_active_published_desc');
            DB::statement('DROP INDEX IF EXISTS idx_pat_tokenable_created_at_desc');
            DB::statement('DROP INDEX IF EXISTS idx_sent_emails_status_created_at_desc');

            return;
        }

        Schema::table('settings', function (Blueprint $table): void {
            $table->dropIndex('idx_settings_group_order');
        });
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropIndex('idx_pages_status_active_published_desc');
        });
        Schema::table('personal_access_tokens', function (Blueprint $table): void {
            $table->dropIndex('idx_pat_tokenable_created_at_desc');
        });
        Schema::table('sent_emails', function (Blueprint $table): void {
            $table->dropIndex('idx_sent_emails_status_created_at_desc');
        });
    }
};
