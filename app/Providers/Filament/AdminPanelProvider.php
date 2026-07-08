<?php

namespace App\Providers\Filament;

use App\Filament\Pages\AbrirCaja;
use App\Filament\Pages\CobrarPage;
use App\Filament\Pages\CocinaPage;
use App\Filament\Pages\MenuDelDiaPage;
use App\Filament\Pages\PosPage;
use App\Filament\Pages\ReportesPage;
use App\Filament\Resources\CajaResource;
use App\Filament\Resources\CategoriaResource;
use App\Filament\Resources\ClienteResource;
use App\Filament\Resources\MenuDiarioResource;
use App\Filament\Resources\MesaResource;
use App\Filament\Resources\MovimientoCajaResource;
use App\Filament\Resources\PedidoResource;
use App\Filament\Resources\ProductoResource;
use App\Filament\Resources\UserResource;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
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
        $primaryColor = '#059669';
        $darkMode = true;
        $adminPath = 'admin';
        $hoverColor = '#047857';

        try {
            $negocio = \App\Models\Negocio::first();
            if ($negocio) {
                if ($negocio->admin_path) $adminPath = $negocio->admin_path;
                if ($negocio->color_primario) $primaryColor = $negocio->color_primario;
                if ($negocio->color_hover) $hoverColor = $negocio->color_hover;
                $darkMode = $negocio->tema_oscuro ?? true;
            }
        } catch (\Exception $e) {
            // DB not ready, use defaults
        }

        return $panel
            ->default()
            ->id('admin')
            ->path($adminPath)
            ->login()
            ->databaseNotifications()
            ->brandName($negocio?->nombre ?? 'Restaurante POS')
            ->brandLogo(fn (): ?string => $negocio?->logo ? asset('storage/' . $negocio->logo) : null)
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => Color::hex($primaryColor),
            ])
            ->darkMode($darkMode, isForced: true)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->navigationGroups([
                'Gestión',
                'Operaciones',
                'Clientes',
                'Configuración',
            ])
            ->navigationItems([
                NavigationItem::make('POS')
                    ->url(fn () => PosPage::getUrl())
                    ->icon('heroicon-o-shopping-cart')
                    ->group('Operaciones')
                    ->sort(1),
                NavigationItem::make('Cocina')
                    ->url(fn () => CocinaPage::getUrl())
                    ->icon('heroicon-o-fire')
                    ->group('Operaciones')
                    ->sort(2),
                NavigationItem::make('Menú del Día')
                    ->url(fn () => MenuDelDiaPage::getUrl())
                    ->icon('heroicon-o-calendar-days')
                    ->group('Operaciones')
                    ->sort(3),
                NavigationItem::make('Cobrar')
                    ->url(fn () => CobrarPage::getUrl())
                    ->icon('heroicon-o-credit-card')
                    ->group('Operaciones')
                    ->sort(4),
                NavigationItem::make('Reportes')
                    ->url(fn () => ReportesPage::getUrl())
                    ->icon('heroicon-o-chart-bar')
                    ->group('Operaciones')
                    ->sort(7),
            ])
            ->middleware([
                \App\Http\Middleware\CheckSystemLock::class,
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
