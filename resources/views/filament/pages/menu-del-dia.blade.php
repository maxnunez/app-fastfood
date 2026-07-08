<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Agregar Producto al Menú de Hoy
        </x-slot>

        <div class="mb-4">
            {{ $this->form }}
        </div>

        <div class="flex gap-2">
            <x-filament::button wire:click="agregar" color="primary">
                Agregar
            </x-filament::button>
            <x-filament::button wire:click="generarMenuAutomatico" color="gray">
                Generar Menú Automático
            </x-filament::button>
            <x-filament::button wire:click="resetearStock" color="danger">
                Resetear Stock
            </x-filament::button>
        </div>
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            Menú de Hoy — {{ now()->isoFormat('dddd D [de] MMMM [de] YYYY') }}
        </x-slot>

        @if ($menuItems->isEmpty())
            <p class="text-gray-400 text-sm">No hay productos en el menú de hoy. Agregue productos arriba.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-gray-200 dark:border-gray-700">
                            <th class="py-2 pr-4">Producto</th>
                            <th class="py-2 pr-4">Categoría</th>
                            <th class="py-2 pr-4">Cant. Inicial</th>
                            <th class="py-2 pr-4">Orden</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menuItems as $item)
                        <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="py-2 pr-4 font-medium">{{ $item->producto?->nombre }}</td>
                            <td class="py-2 pr-4 text-gray-500">{{ $item->producto?->categoria?->nombre }}</td>

                            @if ($editingItemId === $item->id_menu_diario)
                            <td class="py-2 pr-4">
                                <input type="number" wire:model.live="editCantidadInicial"
                                    class="block w-20 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                            </td>
                            <td class="py-2 pr-4">
                                <input type="number" wire:model.live="editOrden"
                                    class="block w-20 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 text-sm">
                            </td>
                            <td class="py-2 whitespace-nowrap">
                                <div class="flex gap-1">
                                    <x-filament::button wire:click="saveEdit({{ $item->id_menu_diario }})" color="success" size="xs">
                                        Guardar
                                    </x-filament::button>
                                    <x-filament::button wire:click="cancelEdit" color="gray" size="xs">
                                        Cancelar
                                    </x-filament::button>
                                </div>
                            </td>
                            @else
                            <td class="py-2 pr-4">{{ $item->cantidad_inicial }}</td>
                            <td class="py-2 pr-4">{{ $item->orden }}</td>
                            <td class="py-2 whitespace-nowrap">
                                <div class="flex gap-1">
                                    <x-filament::button wire:click="startEdit({{ $item->id_menu_diario }})" color="gray" size="xs">
                                        Editar
                                    </x-filament::button>
                                    <x-filament::button wire:click="eliminar({{ $item->id_menu_diario }})" color="danger" size="xs">
                                        Eliminar
                                    </x-filament::button>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
