<?php

namespace App\Filament\Pages;

use App\Models\Caja;
use App\Models\Cliente;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\MovimientoCaja;
use App\Models\Pedido;
use App\Models\Producto;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;

class PosPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $slug = 'pos';

    protected static ?string $title = 'POS - Punto de Venta';

    protected static ?string $navigationLabel = 'POS';

    public ?array $data = [];

    public array $cart = [];

    public string $tipoServicio = 'mesa';

    public ?int $idCliente = null;

    public ?int $idMesa = null;

    public ?string $horaReserva = null;

    public ?string $clienteNombre = null;

    public ?string $clienteTelefono = null;

    public ?string $clienteEmail = null;

    public bool $showCreateCliente = false;

    public string $categoriaActiva = '';

    public ?int $pendingProductoId = null;

    public array $pendingSubopciones = [];

    public int $pendingQty = 1;

    public array $pendingUnitSubopciones = [];

    public int $cartKeyCounter = 0;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function updatedTipoServicio(): void
    {
        $this->idMesa = null;
        $this->horaReserva = null;
    }

    public function showSubopcionSelector(int $productoId): void
    {
        $producto = Producto::with('subopciones.subproducto')->find($productoId);
        if (!$producto || !$producto->activo) return;

        $this->pendingProductoId = $productoId;
        $this->pendingQty = 1;
        $this->pendingSubopciones = $producto->subopciones->map(fn ($s) => [
            'id' => $s->id_subproducto,
            'nombre' => $s->subproducto->nombre,
            'precio' => (float) $s->subproducto->precio,
        ])->toArray();

        $firstSubId = $this->pendingSubopciones[0]['id'] ?? null;
        $this->pendingUnitSubopciones = $firstSubId !== null ? [$firstSubId] : [];
    }

    public function incrementPendingQty(): void
    {
        $menuDiario = \App\Models\MenuDiario::where('id_producto', $this->pendingProductoId)
            ->whereDate('fecha', now())
            ->first();

        $prefix = 'prod_' . $this->pendingProductoId;
        $existingQty = collect($this->cart)
            ->filter(fn($v, $k) => str_starts_with($k, $prefix))
            ->sum('cantidad');

        $maxAvail = $menuDiario ? $menuDiario->disponible : 999;

        if (($existingQty + $this->pendingQty) >= $maxAvail) {
            Notification::make()
                ->title('Stock máximo alcanzado')
                ->body("Disponible: {$maxAvail}")
                ->danger()
                ->send();
            return;
        }

        $this->pendingQty++;
        $firstSubId = $this->pendingSubopciones[0]['id'] ?? null;
        $this->pendingUnitSubopciones[] = $firstSubId;
    }

    public function decrementPendingQty(): void
    {
        if ($this->pendingQty > 1) {
            $this->pendingQty--;
            array_pop($this->pendingUnitSubopciones);
        }
    }

    public function confirmSubopcion(): void
    {
        if (!$this->pendingProductoId) return;

        $producto = Producto::with('subopciones.subproducto')->find($this->pendingProductoId);
        if (!$producto || !$producto->activo) return;

        foreach ($this->pendingUnitSubopciones as $index => $subopcionId) {
            if (!$subopcionId) {
                Notification::make()
                    ->title("Seleccione guarnición para Unidad " . ($index + 1))
                    ->danger()
                    ->send();
                return;
            }
        }

        $menuDiario = \App\Models\MenuDiario::where('id_producto', $this->pendingProductoId)
            ->whereDate('fecha', now())
            ->first();

        foreach ($this->pendingUnitSubopciones as $index => $subopcionId) {
            $this->cartKeyCounter++;
            $key = 'prod_' . $this->pendingProductoId . '_unit_' . $this->cartKeyCounter;

            $subopcion = collect($this->pendingSubopciones)->firstWhere('id', $subopcionId);
            $precioUnitario = (float) $producto->precio + (float) ($subopcion['precio'] ?? 0);

            $this->cart[$key] = [
                'id_producto' => $this->pendingProductoId,
                'nombre' => $producto->nombre,
                'precio' => (float) $producto->precio,
                'precio_total' => $precioUnitario,
                'cantidad' => 1,
                'id_menu_diario' => $menuDiario?->id_menu_diario,
                'stock_max' => $menuDiario ? $menuDiario->disponible : 999,
                'subopcion_id' => $subopcionId,
                'subopcion_nombre' => $subopcion['nombre'] ?? null,
                'subopcion_precio' => $subopcion['precio'] ?? 0,
            ];
        }

        $this->cancelSubopcion();
    }

    public function cancelSubopcion(): void
    {
        $this->pendingProductoId = null;
        $this->pendingSubopciones = [];
        $this->pendingQty = 1;
        $this->pendingUnitSubopciones = [];
    }

    public function addToCart(int $productoId): void
    {
        $producto = Producto::with('subopciones')->find($productoId);
        if (!$producto || !$producto->activo) return;

        if ($producto->subopciones->isNotEmpty()) {
            $this->showSubopcionSelector($productoId);
            return;
        }

        $menuDiario = \App\Models\MenuDiario::where('id_producto', $productoId)
            ->whereDate('fecha', now())
            ->first();

        $key = 'prod_' . $productoId;
        $newQty = isset($this->cart[$key]) ? $this->cart[$key]['cantidad'] + 1 : 1;

        if ($menuDiario && $newQty > $menuDiario->disponible) {
            Notification::make()
                ->title("Stock insuficiente para {$producto->nombre}")
                ->body("Disponible: {$menuDiario->disponible}")
                ->danger()
                ->send();
            return;
        }

        if (isset($this->cart[$key])) {
            $this->cart[$key]['cantidad'] = $newQty;
        } else {
            $this->cart[$key] = [
                'id_producto' => $productoId,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'precio_total' => (float) $producto->precio,
                'cantidad' => 1,
                'id_menu_diario' => $menuDiario?->id_menu_diario,
                'stock_max' => $menuDiario ? $menuDiario->disponible : 999,
                'subopcion_id' => null,
                'subopcion_nombre' => null,
                'subopcion_precio' => 0,
            ];
        }
    }

    public function updateCartQty(string $key, int $cantidad): void
    {
        if ($cantidad <= 0) {
            unset($this->cart[$key]);
            return;
        }

        $item = $this->cart[$key] ?? null;
        if (!$item) return;

        $stockMax = $item['stock_max'] ?? 999;
        if ($cantidad > $stockMax) {
            Notification::make()
                ->title("Stock máximo: {$stockMax}")
                ->danger()
                ->send();
            return;
        }

        $this->cart[$key]['cantidad'] = $cantidad;
    }

    public function removeFromCart(string $key): void
    {
        unset($this->cart[$key]);
    }

    public function getTotalProperty(): float
    {
        return collect($this->cart)->sum(fn ($item) => ($item['precio_total'] ?? $item['precio']) * $item['cantidad']);
    }

    public function getProductosPorCategoriaProperty(): array
    {
        $today = now()->toDateString();
        $menuDiario = \App\Models\MenuDiario::whereDate('fecha', $today)->get()->keyBy('id_producto');

        return Producto::with('categoria', 'subopciones.subproducto')
            ->where('activo', true)
            ->when($this->categoriaActiva, fn($q) => $q->where('id_categoria', $this->categoriaActiva))
            ->get()
            ->map(function ($p) use ($menuDiario) {
                $md = $menuDiario->get($p->id_producto);
                return [
                'id_producto' => $p->id_producto,
                'id_categoria' => $p->id_categoria,
                'categoria' => $p->categoria?->nombre,
                'nombre' => $p->nombre,
                'imagen' => $p->imagen,
                'precio' => (float) $p->precio,
                'stock' => $md ? $md->disponible : null,
                'id_menu_diario' => $md?->id_menu_diario,
                'tiene_subopciones' => $p->subopciones->isNotEmpty(),
                'subopciones' => $p->subopciones->map(fn ($s) => [
                    'id' => $s->id_subproducto,
                    'nombre' => $s->subproducto->nombre,
                    'precio' => (float) $s->subproducto->precio,
                ])->toArray(),
                ];
            })
            ->values()
            ->toArray();
    }

    public function getCategoriasProperty(): array
    {
        return \App\Models\Categoria::withCount('productos')
            ->get()
            ->map(fn($c) => ['id' => $c->id_categoria, 'nombre' => $c->nombre, 'count' => $c->productos_count])
            ->toArray();
    }

    public function getMesasDisponiblesProperty(): array
    {
        return Mesa::where('estado', 'disponible')
            ->get()
            ->mapWithKeys(fn ($m) => [$m->id_mesa => "Mesa {$m->numero} ({$m->capacidad} pers)"])
            ->toArray();
    }

    public function submitOrder(): void
    {
        $this->validate([
            'tipoServicio' => 'required|in:mesa,para_llevar,reserva,delivery',
            'cart' => 'required|array|min:1',
        ]);

        if ($this->tipoServicio === 'mesa' && !$this->idMesa) {
            Notification::make()->title('Debe seleccionar una mesa')->danger()->send();
            return;
        }

        $caja = Caja::abierta()->first();
        if (!$caja) {
            Notification::make()->title('No hay una caja abierta')->danger()->send();
            return;
        }

        if ($this->showCreateCliente && $this->clienteNombre) {
            $cliente = Cliente::create([
                'nombre' => $this->clienteNombre,
                'telefono' => $this->clienteTelefono,
                'email' => $this->clienteEmail,
            ]);
            $this->idCliente = $cliente->id_cliente;
        }

        foreach ($this->cart as $item) {
            if ($item['id_menu_diario']) {
                $menu = \App\Models\MenuDiario::find($item['id_menu_diario']);
                if ($menu && $item['cantidad'] > $menu->disponible) {
                    Notification::make()
                        ->title("Stock insuficiente: {$item['nombre']}")
                        ->body("Disponible: {$menu->disponible}, solicitado: {$item['cantidad']}")
                        ->danger()
                        ->send();
                    return;
                }
            }
        }

        $total = $this->getTotalProperty();

        $pedido = Pedido::create([
            'id_caja' => $caja->id_caja,
            'id_usuario' => auth()->id(),
            'tipo_servicio' => $this->tipoServicio,
            'id_cliente' => $this->idCliente ?: null,
            'id_mesa' => $this->tipoServicio === 'mesa' ? $this->idMesa : null,
            'fecha_pedido' => now(),
            'hora_reserva' => $this->tipoServicio === 'reserva' ? $this->horaReserva : null,
            'estado' => 'pagado',
            'total' => $total,
            'notas' => null,
        ]);

        foreach ($this->cart as $item) {
            $precio = (float) ($item['precio_total'] ?? $item['precio']);
            $cantidad = (int) $item['cantidad'];

            DetallePedido::create([
                'id_pedido' => $pedido->id_pedido,
                'id_menu_diario' => $item['id_menu_diario'],
                'id_subopcion' => $item['subopcion_id'],
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $precio,
            ]);

            if ($item['id_menu_diario']) {
                $menuDiario = \App\Models\MenuDiario::find($item['id_menu_diario']);
                if ($menuDiario) {
                    $menuDiario->increment('cantidad_vendida', $cantidad);
                }
            }
        }

        MovimientoCaja::create([
            'id_caja' => $caja->id_caja,
            'id_pedido' => $pedido->id_pedido,
            'tipo' => 'ingreso',
            'monto' => $total,
            'descripcion' => "Pedido #{$pedido->id_pedido} - {$this->tipoServicio}",
            'fecha_hora' => now(),
        ]);

        $caja->increment('total_ingresos', $total);

        if ($this->tipoServicio === 'mesa' && $this->idMesa) {
            Mesa::find($this->idMesa)?->update(['estado' => 'ocupada']);
        }

        $this->reset(['cart', 'tipoServicio', 'idCliente', 'idMesa', 'horaReserva',
            'clienteNombre', 'clienteTelefono', 'clienteEmail', 'showCreateCliente', 'categoriaActiva',
            'pendingProductoId', 'pendingSubopciones', 'pendingQty', 'pendingUnitSubopciones', 'cartKeyCounter']);

        Notification::make()
            ->title("Pedido #{$pedido->id_pedido} creado exitosamente")
            ->success()
            ->send();
    }

    public function resetCart(): void
    {
        $this->reset(['cart', 'tipoServicio', 'idCliente', 'idMesa', 'horaReserva',
            'clienteNombre', 'clienteTelefono', 'clienteEmail', 'showCreateCliente', 'categoriaActiva',
            'pendingProductoId', 'pendingSubopciones', 'pendingQty', 'pendingUnitSubopciones', 'cartKeyCounter']);
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasAnyRole(['admin', 'cajero', 'mesero']);
    }

    public function getView(): string
    {
        return 'filament.pages.pos-page';
    }
}
