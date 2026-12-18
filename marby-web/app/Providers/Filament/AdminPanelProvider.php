<?php

namespace App\Providers\Filament;

use App\Filament\Support\InitialsAvatarProvider;
use App\Http\Middleware\SecurityHeaders;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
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
            // Change ADMIN_PATH in .env to move the admin away from the well-known /admin address.
            ->path(config('marby.admin_path'))
            ->login()
            ->passwordReset()
            // "Edit profile" lets each admin change their password and turn on two-factor login.
            ->profile(isSimple: false)
            ->multiFactorAuthentication(
                AppAuthentication::make()
                    ->brandName('Marby Admin')
                    ->recoverable(),
                isRequired: (bool) config('marby.require_two_factor'),
            )
            ->brandName('Marby Admin')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('images/logo.png'))
            ->defaultAvatarProvider(InitialsAvatarProvider::class)
            // Same look as the website: theme in resources/css/filament/admin/theme.css, fonts bundled there.
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->font('Karla Variable', provider: LocalFontProvider::class)
            ->renderHook(PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, fn () => new HtmlString(
                '<p class="-mt-2 text-center text-sm text-gray-500 dark:text-gray-400">Sign in to manage the Marby website.</p>'
            ))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, fn () => new HtmlString(
                '<p class="marby-login-footer"><a href="'.e(url('/')).'">&larr; Back to the website</a> &middot; &copy; '.now()->year.' Marby Food Ventures</p>'
            ))
            ->colors([
                // Marby red. 500 and 600 are pinned so white button text passes WCAG AA contrast;
                // otherwise Filament falls back to a pale button with dark text.
                'primary' => array_replace(Color::hex('#e11f26'), [
                    500 => Color::convertToOklch('#e11f26'),
                    600 => Color::convertToOklch('#c8161d'),
                    700 => Color::convertToOklch('#9e1419'),
                ]),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->navigationGroups([
                'Messages',
                'Products',
                'Website Content',
                'Settings',
            ])
            ->navigationItems([
                NavigationItem::make('View website')
                    ->url(fn () => url('/'), shouldOpenInNewTab: true)
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->sort(100),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->spa()
            ->middleware([
                SecurityHeaders::class.':admin',
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
