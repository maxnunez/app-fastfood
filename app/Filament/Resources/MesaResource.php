<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MesaResource\Pages;
use App\Models\Mesa;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MesaResource extends Resource
{
    protected static ?string $model = Mesa::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $slug = 'mesas';

    protected static ?string $navigationGroup = 'Operaciones';

    protected static ?string $modelLabel = 'mesa';

    protected static ?string $pluralModelLabel = 'Mesas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('numero')
                    ->numeric()
                    ->required()
                    ->label('Número'),
                TextInput::make('capacidad')
                    ->numeric()
                    ->required()
                    ->label('Capacidad'),
                Select::make('estado')
                    ->options([
                        'disponible' => 'Disponible',
                        'ocupada' => 'Ocupada',
                        'reservada' => 'Reservada',
                    ])
                    ->required()
                    ->label('Estado'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero')
                    ->sortable()
                    ->label('N° Mesa'),
                TextColumn::make('capacidad')
                    ->label('Capacidad'),
                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'disponible' => 'success',
                        'ocupada' => 'warning',
                        'reservada' => 'info',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'disponible' => 'Disponible',
                        'ocupada' => 'Ocupada',
                        'reservada' => 'Reservada',
                    })
                    ->label('Estado'),
                TextColumn::make('pedidos_count')
                    ->counts('pedidos')
                    ->label('Pedidos')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('cambiarEstado')
                    ->label('Cambiar Estado')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn (Mesa $record) => static::toggleEstado($record))
                    ->color('warning'),
                Action::make('liberar')
                    ->label('Liberar Mesa')
                    ->icon('heroicon-o-check-circle')
                    ->action(fn (Mesa $record) => $record->update(['estado' => 'disponible']))
                    ->color('success')
                    ->visible(fn (Mesa $record) => $record->estado !== 'disponible')
                    ->requiresConfirmation()
                    ->modalHeading('Liberar Mesa')
                    ->modalDescription('¿Está seguro de liberar esta mesa? Quedará disponible para nuevos clientes.')
                    ->modalSubmitActionLabel('Sí, liberar'),
                \Filament\Tables\Actions\EditAction::make(),
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function toggleEstado(Mesa $mesa): void
    {
        $estados = ['disponible', 'ocupada', 'reservada'];
        $currentIndex = array_search($mesa->estado, $estados);
        $nextIndex = ($currentIndex + 1) % count($estados);
        $mesa->update(['estado' => $estados[$nextIndex]]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero', 'mesero']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMesas::route('/'),
            'create' => Pages\CreateMesa::route('/create'),
            'edit' => Pages\EditMesa::route('/{record}/edit'),
        ];
    }
}
