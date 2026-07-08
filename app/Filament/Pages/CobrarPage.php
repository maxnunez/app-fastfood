<?php

namespace App\Filament\Pages;

use App\Models\Caja;
use App\Models\MenuDiario;
use App\Models\MovimientoCaja;
use App\Models\Pedido;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CobrarPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $slug = 'cobrar';

    protected static ?string $title = 'Cobrar';

    protected static ?string $navigationLabel = 'Cobrar';

    protected static ?string $pollInterval = '10s';

    public string $search = '';

    public function mount(): void
    {
        $this->loadPedidos();
    }

    public function updatedSearch(): void
    {
        $this->loadPedidos();
    }

    public Collection $pedidos;

    public function loadPedidos(): void
    {
        $query = Pedido::with(['detallePedidos.menuDiario.producto', 'cliente'])
            ->where('estado', 'pendiente')
            ->orderBy('fecha_pedido', 'asc');

        if ($this->search) {
            $query->whereHas('cliente', fn ($q) => $q->where('nombre', 'like', "%{$this->search}%"));
        }

        $this->pedidos = $query->get();
    }

    public function cobrar(int $pedidoId): void
    {
        $pedido = Pedido::find($pedidoId);
        if (!$pedido || $pedido->estado !== 'pendiente') {
            Notification::make()->title('El pedido ya no está pendiente')->danger()->send();
            return;
        }

        $caja = Caja::abierta()->first();
        if (!$caja) {
            Notification::make()->title('No hay una caja abierta')->danger()->send();
            return;
        }

        $pedido->load('detallePedidos');

        foreach ($pedido->detallePedidos as $detalle) {
            MenuDiario::where('id_menu_diario', $detalle->id_menu_diario)
                ->increment('cantidad_vendida', $detalle->cantidad);
        }

        $pedido->update([
            'estado' => 'pagado',
            'id_caja' => $caja->id_caja,
            'id_usuario' => auth()->id(),
        ]);

        MovimientoCaja::create([
            'id_caja' => $caja->id_caja,
            'id_pedido' => $pedido->id_pedido,
            'tipo' => 'ingreso',
            'monto' => $pedido->total,
            'descripcion' => "Cobro Pedido #{$pedido->id_pedido}",
            'fecha_hora' => now(),
        ]);

        $caja->increment('total_ingresos', $pedido->total);

        $this->loadPedidos();

        Notification::make()
            ->title("Pedido #{$pedidoId} cobrado exitosamente")
            ->success()
            ->send();
    }

    public function tiempoTranscurrido(Pedido $pedido): string
    {
        $diff = now()->diff($pedido->fecha_pedido);
        $parts = [];
        if ($diff->h > 0) $parts[] = "{$diff->h}h";
        if ($diff->i > 0) $parts[] = "{$diff->i}m";
        if (empty($parts)) $parts[] = "{$diff->s}s";
        return implode(' ', $parts);
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero']);
    }

    public function getView(): string
    {
        return 'filament.pages.cobrar-page';
    }
}
