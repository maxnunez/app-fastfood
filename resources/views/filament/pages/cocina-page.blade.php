<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Cocina - Estado de Pedidos
        </x-slot>
        <x-slot name="headerEnd">
            <x-filament::button wire:click="vaciarCocina" color="danger" size="xs"
                wire:confirm="¿Está seguro de vaciar la cocina? Todos los pedidos pendientes pasarán a entregados. Esta acción no se puede deshacer."
                wire:confirm.title="Vaciar Cocina"
                wire:confirm.confirm-action-label="Sí, vaciar cocina">
                Vaciar Cocina
            </x-filament::button>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Column 1: Por Cocinar (pagado) --}}
            <div class="bg-orange-50 dark:bg-orange-900/10 rounded-lg p-5">
                <h3 class="text-sm font-semibold text-orange-700 dark:text-orange-400 uppercase tracking-wider mb-3">
                    Por Cocinar
                    <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs rounded-full bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300">
                        {{ $porCocinar->count() }}
                    </span>
                </h3>
                <div class="space-y-4">
                    @foreach($porCocinar as $pedido)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-orange-200 dark:border-orange-800 p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-lg">#{{ $pedido->id_pedido }}</span>
                            <span class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->diffForHumans() }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1 mb-2">
                            <span class="inline-block px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                {{ $pedido->tipo_servicio }}
                            </span>
                            @if($pedido->cliente)
                            <span>{{ $pedido->cliente->nombre }}</span>
                            @endif
                        </div>
                        @if($pedido->mesa)
                        <div class="text-center bg-yellow-100 dark:bg-yellow-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-yellow-400 dark:border-yellow-600">
                            <span class="text-2xl font-black text-yellow-800 dark:text-yellow-300">Mesa {{ $pedido->mesa->numero }}</span>
                        </div>
                        @endif
                        @if($pedido->tipo_servicio === 'delivery' || $pedido->tipo_servicio === 'para_llevar')
                        <div class="text-center bg-sky-100 dark:bg-sky-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-sky-400 dark:border-sky-600">
                            <span class="text-lg font-black text-sky-800 dark:text-sky-300 uppercase">{{ $pedido->tipo_servicio === 'delivery' ? '🛵 Delivery' : '🛍️ Para Llevar' }}</span>
                        </div>
                        @endif
                        <div class="text-sm mb-3">
                            @foreach($pedido->detallePedidos as $detalle)
                            <div class="flex justify-between text-xs">
                                <span>{{ $detalle->cantidad }}x {{ $detalle->menuDiario?->producto?->nombre ?? 'Producto' }}
                                    @if($detalle->subopcion)
                                    <span class="text-amber-600 dark:text-amber-400 font-medium"> → {{ $detalle->subopcion->nombre }}</span>
                                    @endif
                                </span>
                            </div>
                            @endforeach
                        </div>
                        <button type="button"
                            wire:click="iniciar({{ $pedido->id_pedido }})"
                            class="w-full px-3 py-1.5 text-xs font-semibold rounded-lg bg-primary-600 text-white hover:bg-primary-700 transition-colors">
                            Iniciar
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Column 2: En Preparación --}}
            <div class="bg-blue-50 dark:bg-blue-900/10 rounded-lg p-5">
                <h3 class="text-sm font-semibold text-blue-700 dark:text-blue-400 uppercase tracking-wider mb-3">
                    En Preparación
                    <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                        {{ $enPreparacion->count() }}
                    </span>
                </h3>
                <div class="space-y-4">
                    @foreach($enPreparacion as $pedido)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-blue-200 dark:border-blue-800 p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-lg">#{{ $pedido->id_pedido }}</span>
                            <span class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->diffForHumans() }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1 mb-2">
                            <span class="inline-block px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                {{ $pedido->tipo_servicio }}
                            </span>
                            @if($pedido->cliente)
                            <span>{{ $pedido->cliente->nombre }}</span>
                            @endif
                        </div>
                        @if($pedido->mesa)
                        <div class="text-center bg-yellow-100 dark:bg-yellow-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-yellow-400 dark:border-yellow-600">
                            <span class="text-2xl font-black text-yellow-800 dark:text-yellow-300">Mesa {{ $pedido->mesa->numero }}</span>
                        </div>
                        @endif
                        @if($pedido->tipo_servicio === 'delivery' || $pedido->tipo_servicio === 'para_llevar')
                        <div class="text-center bg-sky-100 dark:bg-sky-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-sky-400 dark:border-sky-600">
                            <span class="text-lg font-black text-sky-800 dark:text-sky-300 uppercase">{{ $pedido->tipo_servicio === 'delivery' ? '🛵 Delivery' : '🛍️ Para Llevar' }}</span>
                        </div>
                        @endif
                        <div class="text-sm mb-3">
                            @foreach($pedido->detallePedidos as $detalle)
                            <div class="flex justify-between text-xs">
                                <span>{{ $detalle->cantidad }}x {{ $detalle->menuDiario?->producto?->nombre ?? 'Producto' }}
                                    @if($detalle->subopcion)
                                    <span class="text-amber-600 dark:text-amber-400 font-medium"> → {{ $detalle->subopcion->nombre }}</span>
                                    @endif
                                </span>
                            </div>
                            @endforeach
                        </div>
                        <button type="button"
                            wire:click="listo({{ $pedido->id_pedido }})"
                            class="w-full px-3 py-1.5 text-xs font-semibold rounded-lg bg-success-600 text-white hover:bg-success-700 transition-colors">
                            Listo
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Column 3: Listos --}}
            <div class="bg-green-50 dark:bg-green-900/10 rounded-lg p-5">
                <h3 class="text-sm font-semibold text-green-700 dark:text-green-400 uppercase tracking-wider mb-3">
                    Listos
                    <span class="ml-2 inline-flex items-center justify-center px-2 py-0.5 text-xs rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">
                        {{ $listos->count() }}
                    </span>
                </h3>
                <div class="space-y-4">
                    @foreach($listos as $pedido)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-green-200 dark:border-green-800 p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-lg">#{{ $pedido->id_pedido }}</span>
                            <span class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->diffForHumans() }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1 mb-2">
                            <span class="inline-block px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                {{ $pedido->tipo_servicio }}
                            </span>
                        </div>
                        @if($pedido->mesa)
                        <div class="text-center bg-yellow-100 dark:bg-yellow-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-yellow-400 dark:border-yellow-600">
                            <span class="text-2xl font-black text-yellow-800 dark:text-yellow-300">Mesa {{ $pedido->mesa->numero }}</span>
                        </div>
                        @endif
                        @if($pedido->tipo_servicio === 'delivery' || $pedido->tipo_servicio === 'para_llevar')
                        <div class="text-center bg-sky-100 dark:bg-sky-900/30 rounded-lg py-2 px-3 mb-3 border-2 border-sky-400 dark:border-sky-600">
                            <span class="text-lg font-black text-sky-800 dark:text-sky-300 uppercase">{{ $pedido->tipo_servicio === 'delivery' ? '🛵 Delivery' : '🛍️ Para Llevar' }}</span>
                        </div>
                        @endif
                        <div class="text-sm">
                            @foreach($pedido->detallePedidos as $detalle)
                            <div class="flex justify-between text-xs">
                                <span>{{ $detalle->cantidad }}x {{ $detalle->menuDiario?->producto?->nombre ?? 'Producto' }}
                                    @if($detalle->subopcion)
                                    <span class="text-amber-600 dark:text-amber-400 font-medium"> → {{ $detalle->subopcion->nombre }}</span>
                                    @endif
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div wire:poll.30s="loadPedidos" class="text-center text-xs text-gray-400 mt-4">
            Auto-actualización cada 30 segundos
        </div>
    </x-filament::section>
</x-filament-panels::page>
