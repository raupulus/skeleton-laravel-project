<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

/**
 * Invalida las claves de caché de métricas del Dashboard Admin
 * y bloques públicos derivados ante cambios en modelos auditados.
 */
trait InvalidatesAdminDashboardCache
{
    /**
     * Registra listeners de ciclo de vida para mantener frescas las estadísticas del dashboard.
     */
    public static function bootInvalidatesAdminDashboardCache(): void
    {
        $invalidate = static function ($model): void {
            Cache::forget('admin_stats_overview');

            if ($model instanceof Post) {
                Cache::forget('admin_posts_chart_6m');
            }

            if ($model instanceof Page) {
                Cache::forget('footer_featured_pages');
            }
        };

        static::saved($invalidate);
        static::deleted($invalidate);

        if (in_array(SoftDeletes::class, class_uses_recursive(static::class), true)) {
            static::registerModelEvent('restored', $invalidate);
        }
    }
}
