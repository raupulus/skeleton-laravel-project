<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Category;
use App\Models\File;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\SentEmail;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\Tag;
use App\Models\User;
use App\Policies\CategoryPolicy;
use App\Policies\FilePolicy;
use App\Policies\PagePolicy;
use App\Policies\PostPolicy;
use App\Policies\SectionPolicy;
use App\Policies\SentEmailPolicy;
use App\Policies\SettingPolicy;
use App\Policies\SlidePolicy;
use App\Policies\TagPolicy;
use App\Policies\UserPolicy;
use App\Services\SeoService;
use App\Services\SettingService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use RuntimeException;
use Spatie\Translatable\Facades\Translatable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SeoService::class);
        $this->app->scoped(SettingService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        DB::prohibitDestructiveCommands($this->app->isProduction());
        Date::use(CarbonImmutable::class);

        Translatable::fallback(
            fallbackLocale: (string) config('locales.default', 'es'),
            fallbackAny: true,
        );

        // Registro explícito de políticas de autorización por modelo
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(File::class, FilePolicy::class);
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Section::class, SectionPolicy::class);
        Gate::policy(SentEmail::class, SentEmailPolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);
        Gate::policy(Slide::class, SlidePolicy::class);
        Gate::policy(Tag::class, TagPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        Password::defaults(function (): Password {
            $rule = Password::min(8);

            return $this->app->isProduction()
                ? $rule->mixedCase()->numbers()->symbols()->uncompromised()
                : $rule;
        });

        // Bloquear scribe:generate en producción para impedir generación con datos reales
        if ($this->app->runningInConsole()) {
            Event::listen(CommandStarting::class, function (CommandStarting $event): void {
                if ($event->command === 'scribe:generate' && $this->app->isProduction()) {
                    throw new RuntimeException(
                        'El comando scribe:generate está bloqueado en producción. Genera y versiona la documentación API desde local con ejemplos sintéticos.'
                    );
                }
            });
        }
    }
}
