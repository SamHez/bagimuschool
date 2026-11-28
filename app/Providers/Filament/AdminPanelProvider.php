<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\SchoolWork;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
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
            ->font('Plus Jakarta Sans', url: asset('fonts/plus-jakarta-sans.css'), provider: LocalFontProvider::class)
            ->colors(['primary' => Color::hex('#901947')])
            ->darkMode(false)
            ->login()
            ->pages([Dashboard::class])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->widgets([SchoolWork::class, AccountWidget::class])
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
