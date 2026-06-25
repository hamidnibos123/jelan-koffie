<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\BestSellingMenuChart;
use App\Filament\Widgets\BusinessInsights;
use App\Filament\Widgets\DailyStatsOverview;
use App\Filament\Widgets\MonthlySalesChart;
use App\Filament\Widgets\OwnerStatsOverview;
use App\Filament\Widgets\PeakTransactionHoursChart;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Widgets\PurchaseStatsOverview;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)

            ->brandName('Jelang Koffie')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2.7rem')
            ->favicon(asset('images/logo.png'))

            ->font('DM Sans')
            ->defaultThemeMode(ThemeMode::Light)
            ->darkMode(false)

            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17.5rem')
            ->maxContentWidth(MaxWidth::Full)

            ->colors([
                'primary' => [
                    50 => '250, 247, 242',
                    100 => '244, 235, 224',
                    200 => '232, 213, 194',
                    300 => '216, 181, 150',
                    400 => '198, 145, 103',
                    500 => '177, 113, 73',
                    600 => '145, 82, 51',
                    700 => '113, 61, 40',
                    800 => '91, 50, 35',
                    900 => '74, 43, 31',
                    950 => '40, 21, 15',
                ],
            ])

            ->viteTheme('resources/css/filament/admin/theme.css')

            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )

            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )

            ->pages([
                Dashboard::class,
            ])

            ->widgets([
                OwnerStatsOverview::class,
                DailyStatsOverview::class,
                PurchaseStatsOverview::class,
                BusinessInsights::class,
                BestSellingMenuChart::class,
                MonthlySalesChart::class,
                PeakTransactionHoursChart::class,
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