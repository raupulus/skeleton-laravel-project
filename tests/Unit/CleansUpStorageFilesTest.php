<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\SettingType;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Prueba real de limpieza física de archivos y miniaturas WebP en DB::afterCommit()
 * sobre el disco public para modelos con CleansUpStorageFiles y Setting.
 */
class CleansUpStorageFilesTest extends TestCase
{
    public function test_replacing_and_deleting_post_image_removes_main_and_thumbnail_files(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('posts/old-hero.webp', 'old-main');
        Storage::disk('public')->put('posts/old-hero-thumb.webp', 'old-thumb');
        Storage::disk('public')->put('posts/new-hero.webp', 'new-main');
        Storage::disk('public')->put('posts/new-hero-thumb.webp', 'new-thumb');

        $post = Post::create([
            'slug' => 'cleanup-post-'.uniqid(),
            'title' => ['es' => 'Post limpieza', 'en' => 'Cleanup post'],
            'image' => 'posts/old-hero.webp',
        ]);

        try {
            $post->update(['image' => 'posts/new-hero.webp']);

            Storage::disk('public')->assertMissing('posts/old-hero.webp');
            Storage::disk('public')->assertMissing('posts/old-hero-thumb.webp');
            Storage::disk('public')->assertExists('posts/new-hero.webp');
            Storage::disk('public')->assertExists('posts/new-hero-thumb.webp');

            $post->forceDelete();

            Storage::disk('public')->assertMissing('posts/new-hero.webp');
            Storage::disk('public')->assertMissing('posts/new-hero-thumb.webp');
        } finally {
            Post::withTrashed()->where('id', $post->id)->forceDelete();
        }
    }

    public function test_replacing_and_deleting_image_setting_removes_main_and_thumbnail_files(): void
    {
        Storage::fake('public');

        Storage::disk('public')->put('settings/logo-v1.webp', 'logo-v1');
        Storage::disk('public')->put('settings/logo-v1-thumb.webp', 'logo-v1-thumb');
        Storage::disk('public')->put('settings/logo-v2.webp', 'logo-v2');
        Storage::disk('public')->put('settings/logo-v2-thumb.webp', 'logo-v2-thumb');

        $setting = Setting::create([
            'key' => 'test_brand_logo_'.uniqid(),
            'display_name' => 'Logo de prueba',
            'value' => 'settings/logo-v1.webp',
            'type' => SettingType::Image,
            'group' => 'general',
            'order' => 99,
        ]);

        try {
            $setting->update(['value' => 'settings/logo-v2.webp']);

            Storage::disk('public')->assertMissing('settings/logo-v1.webp');
            Storage::disk('public')->assertMissing('settings/logo-v1-thumb.webp');
            Storage::disk('public')->assertExists('settings/logo-v2.webp');
            Storage::disk('public')->assertExists('settings/logo-v2-thumb.webp');

            $setting->delete();

            Storage::disk('public')->assertMissing('settings/logo-v2.webp');
            Storage::disk('public')->assertMissing('settings/logo-v2-thumb.webp');
        } finally {
            Setting::where('id', $setting->id)->delete();
        }
    }
}
