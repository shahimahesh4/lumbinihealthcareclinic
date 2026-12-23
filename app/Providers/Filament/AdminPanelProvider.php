<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Forms\Components\Toggle;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Tables\Columns\IconColumn;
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
        Toggle::configureUsing(fn (Toggle $toggle) => $toggle
            ->onColor('success')
            ->offColor('danger')
            ->onIcon('heroicon-m-check')
            ->offIcon('heroicon-m-x-mark'));

        IconColumn::configureUsing(fn (IconColumn $column) => $column
            ->trueColor('success')
            ->falseColor('danger')
            ->trueIcon('heroicon-o-check-circle')
            ->falseIcon('heroicon-o-x-circle'));

        return $panel
            ->default()
            ->id('admin')
            ->path('stnapanel')
            ->login()
            ->brandName('Lumbini Health Care')
            ->brandLogo(fn () => asset('images/logo.jpg'))
            ->brandLogoHeight('2.75rem')
            ->favicon(fn () => asset('images/logo.jpg'))
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->globalSearch(false)
            ->databaseNotifications()
            ->databaseNotificationsPolling('15s')
            ->colors([
                'primary' => [
                    50 => '#e8f3ed',
                    100 => '#cce7d6',
                    200 => '#9acfb0',
                    300 => '#64b282',
                    400 => '#2f8d58',
                    500 => '#0A6438',
                    600 => '#07522E', // LHC logo emerald green
                    700 => '#053E24',
                    800 => '#013220',
                    900 => '#012618',
                    950 => '#00190F',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): \Illuminate\Contracts\View\View => view('filament.components.admin-footer'),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                fn (): \Illuminate\Contracts\View\View => view('filament.components.admin-clock'),
            )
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
