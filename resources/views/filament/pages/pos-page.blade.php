<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left: Products (2/3) --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Service Type Pills --}}
            <div class="flex items-center gap-2 flex-wrap">
                @foreach(['mesa' => 'Mesa', 'para_llevar' => 'Para Llevar', 'reserva' => 'Reserva', 'delivery' => 'Delivery'] as $val => $label)
                <button type="button" wire:click="$set('tipoServicio', '{{ $val }}')"
                    class="px-4 py-2 rounded-full text-sm font-bold transition-colors
                        {{ $tipoServicio === $val
                            ? 'bg-emerald-600 text-white shadow-sm'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            {{-- Mesa selector --}}
            @if ($tipoServicio === 'mesa')
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium whitespace-nowrap">Mesa:</label>
                <select wire:model.live="idMesa"
                    class="block w-full max-w-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    <option value="">Seleccionar mesa</option>
                    @foreach($this->mesasDisponibles as $id => $label)
                    <option value="{{ $id }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Reserva datetime --}}
            @if ($tipoServicio === 'reserva')
            <div class="flex items-center gap-3">
                <label class="text-sm font-medium whitespace-nowrap">Reserva:</label>
                <input type="datetime-local" wire:model.live="horaReserva"
                    class="block w-full max-w-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
            </div>
            @endif

            {{-- Cliente --}}
            <div class="flex items-center gap-3 flex-wrap">
                <label class="text-sm font-medium whitespace-nowrap">Cliente:</label>
                <select wire:model.live="idCliente"
                    class="block w-full max-w-xs rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    <option value="">Seleccionar cliente</option>
                    @foreach(\App\Models\Cliente::all() as $cliente)
                    <option value="{{ $cliente->id_cliente }}">{{ $cliente->nombre }}</option>
                    @endforeach
                </select>
                <button type="button" wire:click="$toggle('showCreateCliente')"
                    class="text-xs text-primary-600 hover:underline whitespace-nowrap">
                    {{ $showCreateCliente ? 'Cancelar' : '+ Nuevo' }}
                </button>
                @if ($showCreateCliente)
                <div class="flex gap-2 w-full">
                    <input type="text" wire:model.live="clienteNombre" placeholder="Nombre"
                        class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    <input type="text" wire:model.live="clienteTelefono" placeholder="Teléfono"
                        class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                    <input type="text" wire:model.live="clienteEmail" placeholder="Email"
                        class="block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                </div>
                @endif
            </div>

            {{-- Category Tabs --}}
            <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-thin">
                <button type="button" wire:click="$set('categoriaActiva', '')"
                    class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors flex-shrink-0
                        {{ $categoriaActiva === '' ? 'bg-primary-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    Todas
                    <span class="ml-1.5 text-xs opacity-75">({{ collect($this->categorias)->sum('count') }})</span>
                </button>
                @foreach($this->categorias as $cat)
                <button type="button" wire:click="$set('categoriaActiva', '{{ $cat['id'] }}')"
                    class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors flex-shrink-0
                        {{ $categoriaActiva == $cat['id'] ? 'bg-primary-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    {{ $cat['nombre'] }}
                    <span class="ml-1.5 text-xs opacity-75">({{ $cat['count'] }})</span>
                </button>
                @endforeach
            </div>

            {{-- Product Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @forelse($this->productosPorCategoria as $producto)
                @php
                $agotado = $producto['stock'] !== null && $producto['stock'] <= 0;
                $bajo = $producto['stock'] !== null && $producto['stock'] > 0 && $producto['stock'] <= 5;
                $keyPrefix = 'prod_' . $producto['id_producto'];
                $cartItems = collect($cart)->filter(fn($v, $k) => str_starts_with($k, $keyPrefix));
                $inCart = $cartItems->isNotEmpty();
                $qty = $cartItems->sum('cantidad');
                @endphp
                <div class="relative rounded-xl border shadow-sm transition-all hover:shadow-md hover:-translate-y-0.5
                    {{ $agotado ? 'bg-gray-50 border-gray-200 dark:bg-gray-800 dark:border-gray-700 opacity-70' : 'bg-white border-gray-200 dark:bg-gray-800 dark:border-gray-700' }}">
                    @if($agotado)
                    <div class="absolute inset-0 z-10 flex items-center justify-center rounded-xl bg-black/40 dark:bg-black/60">
                        <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold uppercase">Agotado</span>
                    </div>
                    @endif

                    @if($bajo)
                    <div class="absolute top-2 right-2 z-10">
                        <span class="bg-amber-400 text-amber-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $producto['stock'] }}</span>
                    </div>
                    @endif

                    <div class="p-0 flex flex-col h-full {{ $agotado ? 'pointer-events-none' : '' }}">
                        @if($producto['imagen'])
                        <div class="w-full h-28 overflow-hidden rounded-t-xl bg-gray-50 dark:bg-gray-700">
                            <img src="{{ asset('storage/' . $producto['imagen']) }}" alt="{{ $producto['nombre'] }}"
                                class="w-full h-full object-cover"
                                loading="lazy">
                        </div>
                        @else
                        <div class="w-full h-16 flex items-center justify-center bg-gray-50 dark:bg-gray-700 rounded-t-xl">
                            <svg class="w-8 h-8 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                        <div class="p-3 flex flex-col flex-1">
                            <h4 class="font-bold text-sm leading-tight text-gray-900 dark:text-white">{{ $producto['nombre'] }}</h4>
                            @if($producto['tiene_subopciones'])
                            <span class="text-xs text-amber-600 font-medium mt-0.5">Incluye guarnición</span>
                            @endif
                            <p class="text-lg font-black text-primary-600 dark:text-primary-400 mt-auto pt-1">
                                Bs.{{ number_format($producto['precio'], 2) }}
                            </p>
                        </div>

                        @if($producto['tiene_subopciones'])
                        <button type="button" wire:click="showSubopcionSelector({{ $producto['id_producto'] }})"
                            class="mt-2 mx-3 mb-3 py-2 rounded-lg bg-amber-500 text-white text-sm font-bold hover:bg-amber-600 transition-colors flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Elegir guarnición
                        </button>
                        @elseif($inCart)
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-100 dark:border-gray-700 px-3 pb-3">
                            <button type="button" wire:click="updateCartQty('{{ $keyPrefix }}', {{ $qty - 1 }})"
                                class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-lg font-bold hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-gray-700 dark:text-gray-200">-</button>
                            <span class="text-lg font-bold text-primary-600 dark:text-primary-400">{{ $qty }}</span>
                            <button type="button" wire:click="updateCartQty('{{ $keyPrefix }}', {{ $qty + 1 }})"
                                class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center text-lg font-bold hover:bg-primary-700 transition-colors">+</button>
                        </div>
                        @else
                        <button type="button" wire:click="addToCart({{ $producto['id_producto'] }})"
                            class="mt-2 mx-3 mb-3 py-2 rounded-lg bg-primary-600 text-white text-sm font-bold hover:bg-primary-700 transition-colors flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Agregar
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-400">No hay productos disponibles</div>
                @endforelse
            </div>
        </div>

        {{-- Right: Cart / Ticket (1/3) --}}
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800/80 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm sticky top-4 flex flex-col" style="max-height: calc(100vh - 8rem);">
                {{-- Cart Header --}}
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Pedido</h3>
                        <span class="bg-primary-600 text-white text-xs font-bold px-2 py-1 rounded-full">{{ count($cart) }}</span>
                    </div>
                </div>

                {{-- Cart Items (scrollable) --}}
                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    @if (empty($cart))
                    <p class="text-gray-400 text-sm text-center py-8">Seleccione productos</p>
                    @else
                    @foreach($cart as $key => $item)
                    @if($item['subopcion_id'])
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100 dark:border-gray-700/50 last:border-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $item['nombre'] }}</p>
                            <p class="text-xs text-amber-600 dark:text-amber-400 truncate">
                                → {{ $item['subopcion_nombre'] }} (Bs.{{ number_format($item['subopcion_precio'], 2) }})
                            </p>
                            <p class="text-xs text-gray-500">Bs.{{ number_format($item['precio_total'] ?? $item['precio'], 2) }}</p>
                        </div>
                        <span class="text-sm font-bold mx-2">1</span>
                        <button type="button" wire:click="removeFromCart('{{ $key }}')"
                            class="w-6 h-6 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    @else
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100 dark:border-gray-700/50 last:border-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $item['nombre'] }}</p>
                            <p class="text-xs text-gray-500">Bs.{{ number_format($item['precio_total'] ?? $item['precio'], 2) }} c/u</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="updateCartQty('{{ $key }}', {{ $item['cantidad'] - 1 }})"
                                class="w-7 h-7 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-sm font-bold hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-gray-700 dark:text-gray-200">-</button>
                            <span class="w-6 text-center text-sm font-bold">{{ $item['cantidad'] }}</span>
                            <button type="button" wire:click="updateCartQty('{{ $key }}', {{ $item['cantidad'] + 1 }})"
                                class="w-7 h-7 rounded-full bg-primary-600 text-white flex items-center justify-center text-sm font-bold hover:bg-primary-700 transition-colors">+</button>
                        </div>
                        <div class="text-right min-w-[70px]">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">Bs.{{ number_format(($item['precio_total'] ?? $item['precio']) * $item['cantidad'], 2) }}</p>
                        </div>
                        <button type="button" wire:click="removeFromCart('{{ $key }}')"
                            class="w-6 h-6 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    @endif
                    @endforeach
                    @endif
                </div>

                {{-- Cart Footer --}}
                @if (!empty($cart))
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 space-y-3 flex-shrink-0">
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span>Subtotal ({{ collect($cart)->sum('cantidad') }} items)</span>
                        <span>Bs.{{ number_format($this->total, 2) }}</span>
                    </div>

                    <div class="flex justify-between items-baseline pt-2 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-lg font-bold text-gray-900 dark:text-white">TOTAL</span>
                        <span class="text-2xl font-black text-primary-600 dark:text-primary-400">Bs.{{ number_format($this->total, 2) }}</span>
                    </div>

                    <button type="button" wire:click="submitOrder" wire:loading.attr="disabled"
                        class="w-full py-4 rounded-xl bg-emerald-600 text-white text-lg font-black hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-150 shadow-lg active:scale-[0.98] flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="submitOrder">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Generar Pedido
                        </span>
                        <span wire:loading wire:target="submitOrder">
                            <svg class="w-5 h-5 inline animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Procesando...
                        </span>
                    </button>

                    <button type="button" wire:click="resetCart"
                        class="w-full py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        Cancelar Pedido
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Sub-opcion Selection Modal --}}
    @if($pendingProductoId)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" wire:click.self="cancelSubopcion">
        @php
        $pendingProducto = collect($this->productosPorCategoria)->firstWhere('id_producto', $pendingProductoId);
        @endphp
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 flex flex-col h-full max-h-[90vh]">
            {{-- Fixed header --}}
            <div class="p-6 pb-0 flex-shrink-0">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Seleccione guarnición</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">para <strong>{{ $pendingProducto['nombre'] ?? 'Producto' }}</strong></p>

                {{-- Quantity stepper --}}
                <div class="flex items-center justify-center gap-4 mb-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl py-3">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Cantidad:</span>
                    <button type="button" wire:click="decrementPendingQty"
                        class="w-9 h-9 rounded-lg bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-lg font-bold hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors text-gray-700 dark:text-gray-200">-</button>
                    <span class="text-xl font-bold text-primary-600 dark:text-primary-400 w-8 text-center">{{ $pendingQty }}</span>
                    <button type="button" wire:click="incrementPendingQty"
                        class="w-9 h-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-lg font-bold hover:bg-primary-700 transition-colors">+</button>
                </div>
            </div>

            {{-- Scrollable units --}}
            <div class="px-6 overflow-y-auto flex-1 min-h-0">
                @for($i = 0; $i < $pendingQty; $i++)
                <div class="mb-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700">
                    <p class="text-sm font-bold text-stone-700 dark:text-stone-300 mb-2 border-b pb-1 border-stone-200 dark:border-stone-600">Unidad {{ $i + 1 }}</p>
                    <div class="space-y-1">
                        @foreach($pendingSubopciones as $sub)
                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-primary-600 dark:hover:text-primary-400 p-2 rounded-lg {{ (isset($pendingUnitSubopciones[$i]) && $pendingUnitSubopciones[$i] == $sub['id']) ? 'bg-primary-50 dark:bg-primary-900/20' : '' }}">
                            <input type="radio" wire:model.live="pendingUnitSubopciones.{{ $i }}" value="{{ $sub['id'] }}"
                                class="text-primary-600 focus:ring-primary-500">
                            <span class="text-gray-900 dark:text-white">{{ $sub['nombre'] }}</span>
                            <span class="text-primary-600 dark:text-primary-400 font-medium text-xs">+Bs. {{ number_format($sub['precio'], 2) }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endfor
            </div>

            {{-- Fixed buttons --}}
            <div class="p-6 pt-0 flex-shrink-0">
                <div class="flex gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" wire:click="cancelSubopcion"
                        class="flex-1 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        Cancelar
                    </button>
                    <button type="button" wire:click="confirmSubopcion"
                        class="flex-1 py-3 rounded-xl bg-emerald-600 text-white text-base font-bold hover:bg-emerald-700 transition-colors shadow-lg">
                        ✅ Agregar ({{ $pendingQty }})
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</x-filament-panels::page>
