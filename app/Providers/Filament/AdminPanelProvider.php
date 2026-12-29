<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\Dashboard;
use App\Support\PanelMenu;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName(config('laundry.name'))
            ->brandLogo(fn (): HtmlString => new HtmlString(view('filament.partials.brand')->render()))
            ->brandLogoHeight('2.5rem')
            ->colors(['primary' => Color::hex('#23408E')])
            ->font('Instrument Sans Variable', provider: LocalFontProvider::class)
            ->viteTheme('resources/css/filament/theme.css')
            ->darkMode(false)
            ->topbar(false)
            ->userMenu(false)
            ->globalSearch(false)
            ->collapsibleNavigationGroups(false)
            ->sidebarWidth('16rem')
            ->maxContentWidth(Width::Full)
            ->pages([Dashboard::class])
            ->navigationItems(PanelMenu::toNavigationItems(PanelMenu::admin()))
            ->renderHook(PanelsRenderHook::BODY_START, fn (): View => view('layouts.partials.mobile-header', ['home' => route('admin.dashboard'), 'openMenu' => '$store.sidebar.open($event.currentTarget)']))
            ->renderHook(PanelsRenderHook::SIDEBAR_LOGO_AFTER, fn (): View => view('layouts.partials.close-menu', ['closeMenu' => '$store.sidebar.close()']))
            ->renderHook(PanelsRenderHook::SIDEBAR_FOOTER, fn (): View => view('layouts.partials.sidebar-footer'))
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
            // 'auth' mengarahkan tamu ke halaman masuk aplikasi, Authenticate memeriksa peran.
            ->authMiddleware(['auth', Authenticate::class]);
    }
}
