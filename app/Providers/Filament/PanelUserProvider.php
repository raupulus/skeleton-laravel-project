<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SetLocale;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PanelUserProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('panel')
            ->path('panel')
            ->login(Login::class)
            ->brandName(fn (): string => (string) setting('site_title', config('app.name')))
            ->favicon(asset('favicon.svg'))
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarCollapsibleOnDesktop()
            ->emailVerification()
            ->unsavedChangesAlerts()
            ->colors(['primary' => Color::Blue])
            ->discoverResources(in: app_path('Filament/Panel/Resources'), for: 'App\\Filament\\Panel\\Resources')
            ->discoverPages(in: app_path('Filament/Panel/Pages'), for: 'App\\Filament\\Panel\\Pages')
            ->pages([Dashboard::class])
            ->discoverWidgets(in: app_path('Filament/Panel/Widgets'), for: 'App\\Filament\\Panel\\Widgets')
            ->widgets([])
            ->navigationItems([
                NavigationItem::make('api_docs')
                    ->label(fn (): string => __('filament.api_docs'))
                    ->url(fn (): string => url('/docs'), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-code-bracket')
                    ->group(fn (): string => __('filament.nav_links'))
                    ->sort(10),
                NavigationItem::make('public_website')
                    ->label(fn (): string => __('filament.go_to_website'))
                    ->url(fn (): string => route('home'))
                    ->icon('heroicon-o-globe-alt')
                    ->group(fn (): string => __('filament.nav_links'))
                    ->sort(11),
            ])
            ->middleware([
                EncryptCookies::class, AddQueuedCookiesToResponse::class, StartSession::class,
                AuthenticateSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class,
                SubstituteBindings::class, DisableBladeIconComponents::class, DispatchServingFilamentEvent::class,
                SetLocale::class, EnsureUserIsActive::class,
            ])
            ->authMiddleware([Authenticate::class])
            ->userMenuItems([
                Action::make('go_website')
                    ->label(fn () => __('filament.go_to_website'))
                    ->icon('heroicon-o-globe-alt')
                    ->url(fn () => route('home'))
                    ->sort(PHP_INT_MAX - 5),
                Action::make('go_admin_panel')
                    ->label(fn () => __('filament.go_to_admin_panel'))
                    ->icon('heroicon-o-shield-check')
                    ->url(fn () => route('filament.admin.pages.dashboard'))
                    ->visible(fn () => auth()->user()?->isActiveAdmin() ?? false)
                    ->sort(PHP_INT_MAX - 4),
                Action::make('lang_es')
                    ->label('Español')
                    ->icon('heroicon-o-check-circle')
                    ->url(fn () => route('language.switch', 'es'))
                    ->color(fn () => app()->getLocale() === 'es' ? 'primary' : 'gray')
                    ->visible(fn () => app()->getLocale() !== 'es')
                    ->sort(PHP_INT_MAX - 2),
                Action::make('lang_en')
                    ->label('English')
                    ->icon('heroicon-o-check-circle')
                    ->url(fn () => route('language.switch', 'en'))
                    ->color(fn () => app()->getLocale() === 'en' ? 'primary' : 'gray')
                    ->visible(fn () => app()->getLocale() !== 'en')
                    ->sort(PHP_INT_MAX - 2),
            ]);
    }
}
