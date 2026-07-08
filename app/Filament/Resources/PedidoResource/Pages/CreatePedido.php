<?php

namespace App\Filament\Resources\PedidoResource\Pages;

use App\Filament\Resources\PedidoResource;
use App\Models\MenuDiario;
use App\Models\MovimientoCaja;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePedido extends CreateRecord
{
    protected static string $resource = PedidoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['detallePedidos'])) {
            foreach ($data['detallePedidos'] as $i => $detalle) {
                $menu = MenuDiario::find($detalle['id_menu_diario']);
                if ($menu && $detalle['cantidad'] > $menu->disponible) {
                    Notification::make()
                        ->title("Stock insuficiente: {$menu->producto->nombre}")
                        ->body("Disponible: {$menu->disponible}, solicitado: {$detalle['cantidad']}")
                        ->danger()
                        ->send();
                    $this->halt();
                }
            }
        }
        return $data;
    }

    protected function handleRecordCreation(array $data): Model
    {
        $record = parent::handleRecordCreation($data);

        foreach ($record->detallePedidos as $detalle) {
            $detalle->menuDiario?->increment('cantidad_vendida', $detalle->cantidad);
        }

        if ($record->total > 0) {
            MovimientoCaja::create([
                'id_caja' => $record->id_caja,
                'id_pedido' => $record->id_pedido,
                'tipo' => 'ingreso',
                'monto' => $record->total,
                'descripcion' => "Pedido #{$record->id_pedido} - {$record->tipo_servicio}",
                'fecha_hora' => now(),
            ]);

            $record->caja?->increment('total_ingresos', $record->total);
        }

        return $record;
    }
}
