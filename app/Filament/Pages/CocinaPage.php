<?php

namespace App\Filament\Pages;

use App\Models\Pedido;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class CocinaPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $slug = 'cocina';

    protected static ?string $title = 'Cocina';

    protected static ?string $navigationLabel = 'Cocina';

    protected static ?string $pollInterval = '30s';

    public Collection $porCocinar;
    public Collection $enPreparacion;
    public Collection $listos;

    public function mount(): void
    {
        $this->loadPedidos();
    }

    public function loadPedidos(): void
    {
        $pedidos = Pedido::with(['detallePedidos.menuDiario.producto', 'detallePedidos.subopcion', 'mesa', 'cliente'])
            ->whereIn('estado', ['pagado', 'en_preparacion', 'listo'])
            ->orderBy('fecha_pedido', 'asc')
            ->get();

        $this->porCocinar = $pedidos->where('estado', 'pagado');
        $this->enPreparacion = $pedidos->where('estado', 'en_preparacion');
        $this->listos = $pedidos->where('estado', 'listo');
    }

    public function iniciar(int $pedidoId): void
    {
        $pedido = Pedido::find($pedidoId);
        if ($pedido && $pedido->estado === 'pagado') {
            $pedido->update(['estado' => 'en_preparacion']);
            $this->loadPedidos();
            Notification::make()->title("Pedido #{$pedidoId} en preparación")->success()->send();
        }
    }

    public function listo(int $pedidoId): void
    {
        $pedido = Pedido::find($pedidoId);
        if ($pedido && $pedido->estado === 'en_preparacion') {
            $pedido->update(['estado' => 'listo']);
            $this->loadPedidos();
            Notification::make()->title("Pedido #{$pedidoId} listo")->success()->send();
        }
    }

    public function vaciarCocina(): void
    {
        $count = Pedido::whereIn('estado', ['pagado', 'en_preparacion', 'listo'])
            ->whereDate('fecha_pedido', today())
            ->update(['estado' => 'entregado']);

        $this->loadPedidos();

        Notification::make()
            ->title("Cocina vaciada — {$count} pedidos marcados como entregados")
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
        return $user->hasRole('admin') || $user->hasRole('cocinero');
    }

    public function getView(): string
    {
        return 'filament.pages.cocina-page';
    }
}
