<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Search --}}
        <div class="w-full">
            <x-filament::input.wrapper class="text-xl">
                <x-filament::input type="search" wire:model.live="search" placeholder="Buscar por nombre del cliente..."
                    class="text-2xl py-4 px-6" />
            </x-filament::input.wrapper>
        </div>

        {{-- Pending orders count --}}
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Pedidos Pendientes: <span class="text-primary-600 font-bold">{{ $pedidos->count() }}</span>
            </h2>
        </div>

        {{-- Order cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 p-4">
            @forelse($pedidos as $pedido)
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-yellow-200 dark:border-yellow-800 p-6 transition hover:shadow-lg">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <span
                                class="text-2xl font-bold text-gray-900 dark:text-white">#{{ $pedido->id_pedido }}</span>
                            <span
                                class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                Pendiente
                            </span>
                        </div>
                        <span class="text-sm text-gray-500 whitespace-nowrap">
                            {{ $this->tiempoTranscurrido($pedido) }}
                        </span>
                    </div>

                    @if ($pedido->cliente)
                        <div class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                            {{ $pedido->cliente->nombre }}
                            @if ($pedido->cliente->telefono)
                                <span class="text-sm font-normal text-gray-500"> -
                                    {{ $pedido->cliente->telefono }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="text-sm text-gray-600 dark:text-gray-400 mb-3 space-y-1">
                        @foreach ($pedido->detallePedidos as $detalle)
                            <div class="flex justify-between">
                                <span>{{ $detalle->cantidad }}x
                                    {{ $detalle->menuDiario?->producto?->nombre ?? 'Producto' }}</span>
                                <span>Bs. {{ number_format($detalle->cantidad * $detalle->precio_unitario, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between items-center border-t border-gray-100 dark:border-gray-700 pt-3">
                        <span class="text-xl font-bold text-primary-600">
                            Bs. {{ number_format($pedido->total, 2) }}
                        </span>
                        <button type="button" wire:click="cobrar({{ $pedido->id_pedido }})"
                            wire:confirm="¿Está seguro de cobrar el Pedido #{{ $pedido->id_pedido }} por Bs. {{ number_format($pedido->total, 2) }}? El pedido pasará a estado pagado."
                            wire:confirm.title="Confirmar Cobro"
                            wire:confirm.confirm-action-label="Sí, cobrar"
                            class="px-6 py-2.5 text-base font-bold rounded-lg bg-success-600 text-white hover:bg-success-700 transition-colors shadow-sm">
                            Cobrar
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="text-6xl mb-4">💰</div>
                    <h3 class="text-xl font-semibold text-gray-500 dark:text-gray-400">
                        @if ($search)
                            No se encontraron pedidos pendientes para "{{ $search }}"
                        @else
                            No hay pedidos pendientes por cobrar
                        @endif
                    </h3>
                </div>
            @endforelse
        </div>

        <div wire:poll.10s="loadPedidos" class="text-center text-xs text-gray-400 mt-4">
            Auto-actualización cada 10 segundos
        </div>
    </div>
</x-filament-panels::page>
