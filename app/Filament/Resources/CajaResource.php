<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CajaResource\Pages;
use App\Filament\Widgets\CajaStatsOverview;
use App\Models\Caja;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CajaResource extends Resource
{
    protected static ?string $model = Caja::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $slug = 'cajas';

    protected static ?string $navigationGroup = 'Operaciones';

    protected static ?string $modelLabel = 'caja';

    protected static ?string $pluralModelLabel = 'Cajas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_caja')
                    ->sortable()
                    ->label('#'),
                TextColumn::make('operador')
                    ->searchable()
                    ->label('Operador'),
                TextColumn::make('fecha_apertura')
                    ->dateTime()
                    ->sortable()
                    ->label('Apertura'),
                TextColumn::make('monto_inicial')
                    ->money('Bs.')
                    ->label('Monto Inicial'),
                TextColumn::make('total_ingresos')
                    ->money('Bs.')
                    ->label('Ingresos'),
                TextColumn::make('total_egresos')
                    ->money('Bs.')
                    ->label('Egresos'),
                TextColumn::make('fecha_cierre')
                    ->dateTime()
                    ->placeholder('Abierta')
                    ->label('Cierre'),
                TextColumn::make('ganancia_neta')
                    ->state(fn (Caja $record): float => ($record->total_ingresos ?? 0) - ($record->total_egresos ?? 0))
                    ->money('Bs.')
                    ->label('Ganancia Neta'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('cerrarCaja')
                    ->label('Cerrar Caja')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->action(fn (Caja $record) => $record->update([
                        'fecha_cierre' => now(),
                        'monto_cierre' => $record->total_ingresos - $record->total_egresos,
                    ]))
                    ->visible(fn (Caja $record): bool => is_null($record->fecha_cierre))
                    ->requiresConfirmation(),
                \Filament\Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCajas::route('/'),
            'view' => Pages\ViewCaja::route('/{record}'),
        ];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero']);
    }

    public static function getWidgets(): array
    {
        return [
            CajaStatsOverview::class,
        ];
    }
}
