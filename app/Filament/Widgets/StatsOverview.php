<?php

namespace App\Filament\Widgets;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use App\Models\Pedido;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static string $pollInterval = '30s';

    protected function getStats(): array
    {
        $cajaAbierta = Caja::abierta()->first();

        return [
            Stat::make('Caja Abierta', $cajaAbierta ? 'Sí - ' . $cajaAbierta->operador : 'No')
                ->description($cajaAbierta ? "Desde {$cajaAbierta->fecha_apertura->format('H:i')}" : 'Ninguna caja abierta')
                ->color($cajaAbierta ? 'success' : 'danger')
                ->icon($cajaAbierta ? 'heroicon-o-lock-open' : 'heroicon-o-lock-closed'),

            Stat::make('Pedidos Hoy', Pedido::whereDate('fecha_pedido', now())->count())
                ->description('Total del día')
                ->color('info')
                ->icon('heroicon-o-clipboard-document-list'),

            Stat::make('Ingresos Hoy', 'Bs. ' . number_format(
                MovimientoCaja::whereDate('fecha_hora', now())
                    ->where('tipo', 'ingreso')
                    ->sum('monto'), 2
            ))
                ->description('Ingresos del día')
                ->color('success')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
