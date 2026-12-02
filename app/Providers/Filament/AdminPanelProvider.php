<?php

namespace App\Providers\Filament;

use App\Filament\Avatar\StaffAvatar;
use App\Filament\Pages\Analytics;
use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\StaffDashboard;
use App\Filament\Widgets\AdmissionsTrend;
use App\Filament\Widgets\RecentSchoolRecords;
use App\Filament\Widgets\SchoolWork;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsIconAlias;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->brandName('Bagimu School Staff')
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('3.25rem')
            ->favicon(asset('images/favicon.png'))
            ->font('Nunito', url: asset('fonts/nunito.css'), provider: LocalFontProvider::class)
            ->colors(['primary' => Color::hex('#901947')])
            ->darkMode(false)
            ->defaultAvatarProvider(StaffAvatar::class)
            ->sidebarWidth('14rem')
            ->collapsedSidebarWidth('3.75rem')
            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups(false)
            ->navigationGroups(['Admissions', 'Recruitment', 'School website', 'Administration'])
            ->icons([
                PanelsIconAlias::SIDEBAR_EXPAND_BUTTON => 'heroicon-o-bars-3',
                PanelsIconAlias::SIDEBAR_EXPAND_BUTTON_RTL => 'heroicon-o-bars-3',
                PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON => 'heroicon-o-bars-3',
                PanelsIconAlias::SIDEBAR_COLLAPSE_BUTTON_RTL => 'heroicon-o-bars-3',
                PanelsIconAlias::TOPBAR_CLOSE_SIDEBAR_BUTTON => 'heroicon-o-bars-3',
            ])
            ->login(Login::class)
            ->pages([StaffDashboard::class, Analytics::class])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->widgets([SchoolWork::class, RecentSchoolRecords::class, AdmissionsTrend::class])
            ->globalSearchKeyBindings(['mod+k', 'ctrl+k'])
            ->globalSearchFieldKeyBindingSuffix()
            ->userMenu(false)
            ->renderHook(PanelsRenderHook::GLOBAL_SEARCH_AFTER, fn () => view('filament.topbar-date'))
            ->renderHook(PanelsRenderHook::GLOBAL_SEARCH_AFTER, fn () => view('filament.topbar-tools'))
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn () => view('filament.styles'))
            ->renderHook(PanelsRenderHook::SIMPLE_PAGE_END, fn () => view('filament.public-link'))
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([Authenticate::class]);
    }
}
