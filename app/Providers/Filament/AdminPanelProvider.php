<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\ActivityFeedWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\SubscriberBreakdownWidget;
use App\Filament\Widgets\SubscriberGrowthWidget;
use App\Filament\Widgets\TopVideosWidget;
use App\Filament\Widgets\ViewsByDayWidget;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            // « Mon compte » : name, email, photo and password of the admin.
            ->profile(isSimple: false)

            // ── Branding ──────────────────────────────────────────
            ->brandName('Référence Pilates')
            ->brandLogo(asset('guest/img/logo/black.png'))
            ->brandLogoHeight('2rem')
            ->darkModeBrandLogo(asset('guest/img/logo/Logo-blanc.svg'))
            ->favicon(asset('guest/img/favicon.png'))
            ->maxContentWidth('full')   // <-- add this

            // ── Colors ────────────────────────────────────────────
            ->colors([
                'primary' => Color::hex('#5a9e96'),   // --rp-teal
                'info'    => Color::hex('#90cdc5'),   // --rp-teal-l
                'success' => Color::hex('#3d7b74'),   // --rp-teal-d
                'warning' => Color::hex('#c8a96a'),   // --rp-gold
                'danger'  => Color::hex('#991a15'),   // --rp-brown-l
            ])
            ->font('Raleway', provider: GoogleFontProvider::class)
            ->renderHook(
                \Filament\View\PanelsRenderHook::STYLES_AFTER,
                fn () => view('filament.category-tree-styles'),
                scopes: \App\Filament\Resources\Categories\Pages\CategoryTree::class,
            )
            // Admin login page in the site's style.
            ->renderHook(\Filament\View\PanelsRenderHook::STYLES_AFTER, fn () => view('filament.auth.login-styles'), scopes: \Filament\Auth\Pages\Login::class)
            ->renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => view('filament.auth.login-before'))
            ->renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER, fn () => view('filament.auth.login-after'))
            // Shortcut back to the member area, next to the user menu.
            ->renderHook(
                \Filament\View\PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.member-area-link'),
            )

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                StatsOverviewWidget::class,
                SubscriberGrowthWidget::class,
                SubscriberBreakdownWidget::class,
                TopVideosWidget::class,
                ActivityFeedWidget::class,
                ViewsByDayWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
