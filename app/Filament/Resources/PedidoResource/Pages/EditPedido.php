<?php

namespace App\Filament\Resources\PedidoResource\Pages;

use App\Filament\Resources\PedidoResource;
use App\Models\MenuDiario;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPedido extends EditRecord
{
    protected static string $resource = PedidoResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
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

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
