<?php

namespace App\Filament\Resources\CajaResource\Pages;

use App\Filament\Resources\CajaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCajas extends ListRecords
{
    protected static string $resource = CajaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('abrirCaja')
                ->label('Abrir Caja')
                ->icon('heroicon-o-plus-circle')
                ->url(\App\Filament\Pages\AbrirCaja::getUrl())
                ->color('success'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\CajaStatsOverview::class,
        ];
    }
}
