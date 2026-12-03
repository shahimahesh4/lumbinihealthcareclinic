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
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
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
            ->colors([
                'primary' => [
                    50 => '#fff1f2',
                    100 => '#ffe4e6',
                    200 => '#fecdd3',
                    300 => '#fda4af',
                    400 => '#fb7185',
                    500 => '#f43f5e',
                    600 => '#b10303', // Brivona crimson brand color
                    700 => '#be123c',
                    800 => '#9f1239',
                    900 => '#881337',
                    950 => '#4c0519',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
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
