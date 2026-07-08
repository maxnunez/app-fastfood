<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\DetallePedido;
use App\Models\MenuDiario;
use App\Models\Mesa;
use App\Models\Negocio;
use App\Models\Pedido;
use App\Models\ProductoSubopcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class MenuController extends Controller
{
    public function home()
    {
        $negocio = Negocio::first();
        $today = today();

        $menu = MenuDiario::with('producto.categoria')
            ->where('fecha', $today)
            ->whereHas('producto', fn($q) => $q->where('activo', true))
            ->orderBy('orden')
            ->get()
            ->groupBy(fn($item) => $item->producto->categoria->nombre)
            ->reject(fn($items, $categoria) => $categoria === 'Guarniciones');

        return view('menu.index', compact('negocio', 'menu', 'today'));
    }

    public function ordenar()
    {
        $negocio = Negocio::first();
        $today = today();

        $menu = MenuDiario::with('producto.categoria', 'producto.subopciones.subproducto')
            ->where('fecha', $today)
            ->whereHas('producto', fn($q) => $q->where('activo', true))
            ->orderBy('orden')
            ->get()
            ->filter(fn($item) => $item->disponible > 0)
            ->groupBy(fn($item) => $item->producto->categoria->nombre)
            ->reject(fn($items, $categoria) => $categoria === 'Guarniciones');

        $mesasDisponibles = Mesa::where('estado', 'disponible')->get();

        return view('menu.ordenar', compact('negocio', 'menu', 'mesasDisponibles'));
    }

    public function guardarOrden(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'tipo_servicio' => 'required|in:reserva,para_llevar,para_mesa',
            'items' => 'required|array|min:1',
            'items.*' => 'integer|min:0',
            'subopcion' => 'nullable|array',
            'subopcion.*' => 'array',
            'subopcion.*.*' => 'integer|exists:productos,id_producto',
            'id_mesa' => 'required_if:tipo_servicio,para_mesa|integer|exists:mesas,id_mesa',
        ]);

        if ($validated['tipo_servicio'] === 'para_mesa') {
            $mesa = Mesa::find($validated['id_mesa']);
            if (!$mesa || $mesa->estado !== 'disponible') {
                return back()->withErrors(['id_mesa' => 'La mesa seleccionada ya no está disponible.']);
            }
        }

        $cliente = Cliente::firstOrCreate(
            ['nombre' => $validated['nombre']],
            ['telefono' => $validated['telefono'] ?? null]
        );

        $today = today();
        $total = 0;
        $detalles = [];

        foreach ($validated['items'] as $menuDiarioId => $cantidad) {
            $menuItem = MenuDiario::with('producto.subopciones.subproducto')
                ->where('id_menu_diario', $menuDiarioId)
                ->whereDate('fecha', $today)
                ->first();

            if (!$menuItem || $menuItem->disponible < $cantidad) {
                $nombre = $menuItem?->producto?->nombre ?? 'Producto';
                return back()->withErrors(['items' => "'{$nombre}' no tiene suficiente stock disponible."]);
            }

            $producto = $menuItem->producto;
            $tieneSubopciones = $producto->subopciones->isNotEmpty();

            if ($tieneSubopciones) {
                $subopcionesSeleccionadas = $validated['subopcion'][$menuDiarioId] ?? [];

                if (count($subopcionesSeleccionadas) < $cantidad) {
                    return back()->withErrors(['subopcion' => "Debe seleccionar una guarnición para cada unidad de '{$producto->nombre}'."]);
                }

                for ($i = 0; $i < $cantidad; $i++) {
                    $subopcionId = $subopcionesSeleccionadas[$i] ?? null;
                    if (!$subopcionId) {
                        return back()->withErrors(['subopcion' => "Guarnición faltante para unidad " . ($i + 1) . " de '{$producto->nombre}'."]);
                    }

                    $pertenece = $producto->subopciones->firstWhere('id_subproducto', $subopcionId);
                    if (!$pertenece) {
                        return back()->withErrors(['subopcion' => "La guarnición seleccionada no pertenece a '{$producto->nombre}'."]);
                    }

                    $subopcionProducto = \App\Models\Producto::find($subopcionId);
                    $precioUnitario = $producto->precio + ($subopcionProducto?->precio ?? 0);
                    $total += $precioUnitario;

                    $detalles[] = [
                        'id_menu_diario' => $menuItem->id_menu_diario,
                        'id_subopcion' => $subopcionId,
                        'cantidad' => 1,
                        'precio_unitario' => $precioUnitario,
                    ];
                }
            } else {
                $precioUnitario = $producto->precio;
                $subtotal = $precioUnitario * $cantidad;
                $total += $subtotal;

                $detalles[] = [
                    'id_menu_diario' => $menuItem->id_menu_diario,
                    'id_subopcion' => null,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                ];
            }
        }

        $tiempoEstimado = rand(20, 40);

        $pedido = Pedido::create([
            'id_cliente' => $cliente->id_cliente,
            'id_mesa' => $validated['tipo_servicio'] === 'para_mesa' ? $validated['id_mesa'] : null,
            'tipo_servicio' => $validated['tipo_servicio'],
            'fecha_pedido' => now(),
            'hora_estimada_entrega' => now()->addMinutes($tiempoEstimado),
            'estado' => 'pendiente',
            'total' => $total,
        ]);

        if ($validated['tipo_servicio'] === 'para_mesa' && $validated['id_mesa']) {
            Mesa::find($validated['id_mesa'])->update(['estado' => 'ocupada']);
        }

        foreach ($detalles as $detalle) {
            DetallePedido::create([
                'id_pedido' => $pedido->id_pedido,
                'id_menu_diario' => $detalle['id_menu_diario'],
                'id_subopcion' => $detalle['id_subopcion'],
                'cantidad' => $detalle['cantidad'],
                'precio_unitario' => $detalle['precio_unitario'],
            ]);
        }

        return redirect()->route('ordenar')
            ->with('success', "Pedido #{$pedido->id_pedido} registrado. Tiempo estimado: {$tiempoEstimado} min. Diríjase a caja para pagar.");
    }
}
