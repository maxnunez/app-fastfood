<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuDiarioResource\Pages;
use App\Models\MenuDiario;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ReplicateAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MenuDiarioResource extends Resource
{
    protected static ?string $model = MenuDiario::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $slug = 'menu-diario';

    protected static ?string $navigationGroup = 'Gestión';

    protected static ?string $modelLabel = 'menú diario';

    protected static ?string $pluralModelLabel = 'Menú Diario';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('id_producto')
                    ->relationship('producto', 'nombre')
                    ->required()
                    ->label('Producto'),
                DatePicker::make('fecha')
                    ->default(now())
                    ->required()
                    ->label('Fecha'),
                TextInput::make('cantidad_inicial')
                    ->numeric()
                    ->default(0)
                    ->required()
                    ->label('Cantidad Inicial'),
                TextInput::make('cantidad_vendida')
                    ->numeric()
                    ->default(0)
                    ->label('Cantidad Vendida'),
                TextInput::make('orden')
                    ->numeric()
                    ->default(0)
                    ->label('Orden'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('producto.nombre')
                    ->searchable()
                    ->sortable()
                    ->label('Producto'),
                TextColumn::make('fecha')
                    ->date()
                    ->sortable()
                    ->label('Fecha'),
                TextColumn::make('cantidad_inicial')
                    ->label('Cant. Inicial'),
                TextColumn::make('cantidad_vendida')
                    ->label('Cant. Vendida'),
                TextColumn::make('orden')
                    ->sortable()
                    ->label('Orden'),
                TextColumn::make('disponible')
                    ->state(fn (MenuDiario $record): int => $record->cantidad_inicial - $record->cantidad_vendida)
                    ->label('Disponible'),
            ])
            ->filters([
                Filter::make('fecha')
                    ->form([
                        DatePicker::make('fecha_desde')->label('Desde'),
                        DatePicker::make('fecha_hasta')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['fecha_desde'], fn ($q, $v) => $q->whereDate('fecha', '>=', $v))
                        ->when($data['fecha_hasta'], fn ($q, $v) => $q->whereDate('fecha', '<=', $v)))
                    ->label('Fecha'),
                SelectFilter::make('id_producto')
                    ->relationship('producto', 'nombre')
                    ->label('Producto'),
            ])
            ->actions([
                ReplicateAction::make()
                    ->label('Duplicar')
                    ->excludeAttributes(['fecha'])
                    ->mutateRecordDataUsing(fn (array $data): array => [
                        ...$data,
                        'fecha' => now()->toDateString(),
                        'cantidad_vendida' => 0,
                    ]),
                \Filament\Tables\Actions\EditAction::make(),
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('orden')
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListMenuDiarios::route('/'),
            'create' => Pages\CreateMenuDiario::route('/create'),
            'edit' => Pages\EditMenuDiario::route('/{record}/edit'),
        ];
    }
}
