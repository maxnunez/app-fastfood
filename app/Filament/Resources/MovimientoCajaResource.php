<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MovimientoCajaResource\Pages;
use App\Models\MovimientoCaja;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MovimientoCajaResource extends Resource
{
    protected static ?string $model = MovimientoCaja::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $slug = 'movimientos';

    protected static ?string $navigationGroup = 'Operaciones';

    protected static ?string $modelLabel = 'movimiento';

    protected static ?string $pluralModelLabel = 'Movimientos de Caja';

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
                    ->label('Caja #'),
                TextColumn::make('tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ingreso' => 'success',
                        'egreso' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => $state === 'ingreso' ? 'Ingreso' : 'Egreso')
                    ->label('Tipo'),
                TextColumn::make('monto')
                    ->money('Bs.')
                    ->label('Monto'),
                TextColumn::make('descripcion')
                    ->limit(50)
                    ->label('Descripción'),
                TextColumn::make('pedido.id_pedido')
                    ->label('Pedido #'),
                TextColumn::make('fecha_hora')
                    ->dateTime()
                    ->sortable()
                    ->label('Fecha/Hora'),
            ])
            ->defaultSort('fecha_hora', 'desc')
            ->filters([
                SelectFilter::make('tipo')
                    ->options([
                        'ingreso' => 'Ingreso',
                        'egreso' => 'Egreso',
                    ])
                    ->label('Tipo'),
                SelectFilter::make('id_caja')
                    ->relationship('caja', 'id_caja')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "Caja #{$record->id_caja} - {$record->operador}")
                    ->label('Caja'),
                Filter::make('fecha_hora')
                    ->form([
                        \Filament\Forms\Components\DateTimePicker::make('desde')->label('Desde'),
                        \Filament\Forms\Components\DateTimePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['desde'], fn ($q, $v) => $q->where('fecha_hora', '>=', $v))
                        ->when($data['hasta'], fn ($q, $v) => $q->where('fecha_hora', '<=', $v)))
                    ->label('Rango de Fechas'),
            ])
            ->actions([
                \Filament\Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero']);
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
            'index' => Pages\ListMovimientoCajas::route('/'),
            'view' => Pages\ViewMovimientoCaja::route('/{record}'),
        ];
    }
}
