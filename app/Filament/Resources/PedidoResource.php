<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PedidoResource\Pages;
use App\Models\Caja;
use App\Models\DetallePedido;
use App\Models\MenuDiario;
use App\Models\MovimientoCaja;
use App\Models\Pedido;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PedidoResource extends Resource
{
    protected static ?string $model = Pedido::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $slug = 'pedidos';

    protected static ?string $navigationGroup = 'Operaciones';

    protected static ?string $modelLabel = 'pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('id_caja')
                    ->relationship('caja', 'id_caja')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "Caja #{$record->id_caja} - {$record->operador}")
                    ->default(fn () => Caja::abierta()->first()?->id_caja)
                    ->required()
                    ->label('Caja'),
                Select::make('id_usuario')
                    ->relationship('usuario', 'name')
                    ->default(fn () => auth()->id())
                    ->required()
                    ->label('Usuario'),
                Select::make('tipo_servicio')
                    ->options([
                        'mesa' => 'Mesa',
                        'para_llevar' => 'Para Llevar',
                        'reserva' => 'Reserva',
                        'delivery' => 'Delivery',
                    ])
                    ->reactive()
                    ->afterStateUpdated(fn (callable $set) => $set('id_mesa', null))
                    ->required()
                    ->label('Tipo de Servicio'),
                Select::make('id_cliente')
                    ->relationship('cliente', 'nombre')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('nombre')->required()->label('Nombre'),
                        TextInput::make('telefono')->label('Teléfono'),
                        TextInput::make('email')->label('Email'),
                    ])
                    ->label('Cliente'),
                Select::make('id_mesa')
                    ->relationship('mesa', 'numero', fn (Builder $query) => $query->where('estado', 'disponible'))
                    ->visible(fn (callable $get) => $get('tipo_servicio') === 'mesa')
                    ->required(fn (callable $get) => $get('tipo_servicio') === 'mesa')
                    ->label('Mesa'),
                DateTimePicker::make('fecha_pedido')
                    ->default(now())
                    ->required()
                    ->label('Fecha del Pedido'),
                DateTimePicker::make('hora_reserva')
                    ->visible(fn (callable $get) => $get('tipo_servicio') === 'reserva')
                    ->label('Hora de Reserva'),
                DateTimePicker::make('hora_estimada_entrega')
                    ->label('Hora Est. Entrega'),
                Select::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'pagado' => 'Pagado',
                        'en_preparacion' => 'En Preparación',
                        'listo' => 'Listo',
                        'entregado' => 'Entregado',
                        'cancelado' => 'Cancelado',
                    ])
                    ->default('pendiente')
                    ->required()
                    ->label('Estado'),
                TextInput::make('total')
                    ->numeric()
                    ->disabled()
                    ->label('Total'),
                Textarea::make('notas')
                    ->label('Notas'),
                Repeater::make('detallePedidos')
                    ->relationship()
                    ->schema([
                        Select::make('id_menu_diario')
                            ->label('Producto')
                            ->options(fn () => MenuDiario::with('producto')
                                ->whereDate('fecha', now())
                                ->get()
                                ->mapWithKeys(fn ($item) => [
                                    $item->id_menu_diario => "{$item->producto->nombre} (Bs.{$item->producto->precio}) - Disp:{$item->disponible}",
                                ]))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function (callable $set, $state) {
                                $menuItem = MenuDiario::with('producto')->find($state);
                                if ($menuItem) {
                                    $set('precio_unitario', $menuItem->producto->precio);
                                    $set('stock_max', $menuItem->disponible);
                                }
                            })
                            ->searchable(),
                        TextInput::make('cantidad')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn () => null)
                            ->label('Cantidad'),
                        TextInput::make('stock_max')
                            ->hidden()
                            ->default(999),
                        TextInput::make('precio_unitario')
                            ->numeric()
                            ->disabled()
                            ->prefix('Bs.')
                            ->label('Precio Unitario'),
                        TextInput::make('subtotal')
                            ->reactive()
                            ->state(fn (callable $get) => ($get('cantidad') ?? 0) * ($get('precio_unitario') ?? 0))
                            ->disabled()
                            ->prefix('Bs.')
                            ->label('Subtotal'),
                    ])
                    ->columns(4)
                    ->columnSpanFull()
                    ->label('Detalle del Pedido'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pedido')
                    ->sortable()
                    ->label('#'),
                TextColumn::make('tipo_servicio')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'mesa' => 'success',
                        'para_llevar' => 'warning',
                        'reserva' => 'info',
                        'delivery' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mesa' => 'Mesa',
                        'para_llevar' => 'Para Llevar',
                        'reserva' => 'Reserva',
                        'delivery' => 'Delivery',
                        default => $state,
                    })
                    ->label('Servicio'),
                TextColumn::make('cliente.nombre')
                    ->searchable()
                    ->label('Cliente'),
                TextColumn::make('mesa.numero')
                    ->label('Mesa'),
                TextColumn::make('fecha_pedido')
                    ->dateTime()
                    ->sortable()
                    ->label('Fecha'),
                TextColumn::make('hora_estimada_entrega')
                    ->dateTime()
                    ->label('Est. Entrega'),
                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pendiente' => 'warning',
                        'pagado' => 'warning',
                        'en_preparacion' => 'info',
                        'listo' => 'success',
                        'entregado' => 'gray',
                        'cancelado' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pendiente' => 'Pendiente',
                        'pagado' => 'Pagado',
                        'en_preparacion' => 'En Preparación',
                        'listo' => 'Listo',
                        'entregado' => 'Entregado',
                        'cancelado' => 'Cancelado',
                    })
                    ->label('Estado'),
                TextColumn::make('total')
                    ->money('Bs.')
                    ->sortable()
                    ->label('Total'),
                TextColumn::make('usuario.name')
                    ->label('Usuario'),
            ])
            ->defaultSort('fecha_pedido', 'desc')
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'pagado' => 'Pagado',
                        'en_preparacion' => 'En Preparación',
                        'listo' => 'Listo',
                        'entregado' => 'Entregado',
                        'cancelado' => 'Cancelado',
                    ])
                    ->label('Estado'),
                SelectFilter::make('tipo_servicio')
                    ->options([
                        'mesa' => 'Mesa',
                        'para_llevar' => 'Para Llevar',
                        'reserva' => 'Reserva',
                        'delivery' => 'Delivery',
                    ])
                    ->label('Tipo Servicio'),
                Filter::make('fecha_pedido')
                    ->form([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['desde'], fn ($q, $v) => $q->whereDate('fecha_pedido', '>=', $v))
                        ->when($data['hasta'], fn ($q, $v) => $q->whereDate('fecha_pedido', '<=', $v)))
                    ->label('Fecha'),
                SelectFilter::make('id_caja')
                    ->relationship('caja', 'id_caja')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "Caja #{$record->id_caja} - {$record->operador}")
                    ->label('Caja'),
            ])
            ->actions([
                Action::make('cambiarEstado')
                    ->label('Cambiar Estado')
                    ->icon('heroicon-o-arrow-path')
                    ->action(fn (Pedido $record) => static::avanzarEstado($record))
                    ->color('warning')
                    ->visible(fn (Pedido $record) => in_array($record->estado, ['pendiente', 'pagado', 'en_preparacion', 'listo'])),
                Action::make('liberarMesa')
                    ->label('Liberar Mesa')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Liberar Mesa')
                    ->modalDescription('¿Está seguro de liberar esta mesa? La mesa quedará disponible para nuevos clientes.')
                    ->modalSubmitActionLabel('Sí, liberar')
                    ->action(fn (Pedido $record) => static::liberarMesa($record))
                    ->visible(fn (Pedido $record) => $record->id_mesa && $record->estado !== 'cancelado'),
                Action::make('cancelar')
                    ->label('Cancelar Pedido')
                    ->icon('heroicon-o-x-circle')
                    ->action(fn (Pedido $record) => static::cancelarPedido($record))
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Cancelar Pedido')
                    ->modalDescription('¿Está seguro de cancelar este pedido? Esta acción no se puede deshacer.')
                    ->modalSubmitActionLabel('Sí, cancelar')
                    ->visible(fn (Pedido $record) => in_array($record->estado, ['pendiente', 'pagado', 'en_preparacion'])),
                \Filament\Tables\Actions\EditAction::make(),
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function avanzarEstado(Pedido $pedido): void
    {
        $nextState = match ($pedido->estado) {
            'pendiente' => 'pagado',
            'pagado' => 'en_preparacion',
            'en_preparacion' => 'listo',
            'listo' => 'entregado',
            default => $pedido->estado,
        };

        if ($pedido->estado === 'pendiente' && $nextState === 'pagado') {
            $pedido->load('detallePedidos');
            foreach ($pedido->detallePedidos as $detalle) {
                $detalle->menuDiario?->increment('cantidad_vendida', $detalle->cantidad);
            }
        }

        if ($nextState === 'entregado' && $pedido->id_mesa) {
            $pedido->mesa?->update(['estado' => 'disponible']);
        }

        $pedido->update(['estado' => $nextState]);
    }

    public static function cancelarPedido(Pedido $pedido): void
    {
        foreach ($pedido->detallePedidos as $detalle) {
            $detalle->menuDiario?->decrement('cantidad_vendida', $detalle->cantidad);
        }

        if ($pedido->id_mesa) {
            $pedido->mesa?->update(['estado' => 'disponible']);
        }

        $pedido->update(['estado' => 'cancelado']);
    }

    public static function liberarMesa(Pedido $pedido): void
    {
        if ($pedido->id_mesa) {
            $pedido->mesa?->update(['estado' => 'disponible']);
            $pedido->update(['estado' => 'entregado']);
        }
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero', 'mesero', 'cocinero']);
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
            'index' => Pages\ListPedidos::route('/'),
            'create' => Pages\CreatePedido::route('/create'),
            'edit' => Pages\EditPedido::route('/{record}/edit'),
        ];
    }
}
