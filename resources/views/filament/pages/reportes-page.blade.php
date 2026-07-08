<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Reportes
        </x-slot>

        <div class="mb-6">
            {{ $this->form }}
            <div class="mt-3">
                <x-filament::button wire:click="calcular" color="primary">
                    Generar Reporte
                </x-filament::button>
            </div>
        </div>
    </x-filament::section>

    @if (!empty($stats))
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Pedidos</p>
            <p class="text-2xl font-bold">{{ $stats['total_pedidos'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Ingresos</p>
            <p class="text-2xl font-bold text-success-600">Bs. {{ number_format($stats['total_ingresos'], 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Egresos</p>
            <p class="text-2xl font-bold text-danger-600">Bs. {{ number_format($stats['total_egresos'], 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-sm text-gray-500 dark:text-gray-400">Ganancia Neta</p>
            <p class="text-2xl font-bold {{ $stats['ganancia_neta'] >= 0 ? 'text-success-600' : 'text-danger-600' }}">
                Bs. {{ number_format($stats['ganancia_neta'], 2) }}
            </p>
        </div>
    </div>

    <x-filament::section>
        <x-slot name="heading">
            Resumen Diario
        </x-slot>

        @if (!empty($dailySummary))
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-200 dark:border-gray-700">
                        <th class="py-2">Fecha</th>
                        <th class="py-2 text-right">Pedidos</th>
                        <th class="py-2 text-right">Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailySummary as $row)
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <td class="py-2">{{ $row['fecha'] }}</td>
                        <td class="py-2 text-right">{{ $row['total'] }}</td>
                        <td class="py-2 text-right">Bs. {{ number_format($row['ingresos'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-400 text-sm">No hay datos para el período seleccionado.</p>
        @endif
    </x-filament::section>
    @endif
</x-filament-panels::page>
