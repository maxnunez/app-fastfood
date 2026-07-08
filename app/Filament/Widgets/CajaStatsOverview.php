<?php

namespace App\Filament\Widgets;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CajaStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static string $pollInterval = '30s';

    protected function getStats(): array
    {
        $hoy = now()->toDateString();

        $cajasAbiertasHoy = Caja::whereDate('fecha_apertura', $hoy)->count();
        $cajasActivas = Caja::abierta()->count();

        $ingresosHoy = MovimientoCaja::whereDate('fecha_hora', $hoy)
            ->where('tipo', 'ingreso')
            ->sum('monto');

        return [
            Stat::make('Cajas Abiertas Hoy', $cajasAbiertasHoy)
                ->description("{$cajasActivas} actualmente activas")
                ->color('success')
                ->icon('heroicon-o-calculator'),

            Stat::make('Ingresos Hoy', 'Bs. ' . number_format($ingresosHoy, 2))
                ->description('Total ingresado el día de hoy')
                ->color('success')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
