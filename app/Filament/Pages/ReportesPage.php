<?php

namespace App\Filament\Pages;

use App\Models\MovimientoCaja;
use App\Models\Pedido;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReportesPage extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $slug = 'reportes';

    protected static ?string $title = 'Reportes';

    protected static ?string $navigationLabel = 'Reportes';

    public ?array $data = [];

    public array $stats = [];
    public array $dailySummary = [];

    public function mount(): void
    {
        $this->form->fill([
            'desde' => now()->startOfMonth()->toDateString(),
            'hasta' => now()->toDateString(),
        ]);
        $this->calcular();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                DatePicker::make('desde')
                    ->required()
                    ->label('Desde'),
                DatePicker::make('hasta')
                    ->required()
                    ->label('Hasta'),
            ])
            ->statePath('data');
    }

    public function calcular(): void
    {
        $desde = $this->data['desde'] ?? now()->startOfMonth()->toDateString();
        $hasta = $this->data['hasta'] ?? now()->toDateString();

        $estadosPagados = ['pagado', 'en_preparacion', 'listo', 'entregado'];

        $pedidosPagados = Pedido::whereBetween('fecha_pedido', [$desde, $hasta . ' 23:59:59'])
            ->whereIn('estado', $estadosPagados);

        $totalPedidos = (clone $pedidosPagados)->count();

        $totalIngresos = (clone $pedidosPagados)->sum('total');

        $totalEgresos = MovimientoCaja::where('tipo', 'egreso')
            ->whereBetween('fecha_hora', [$desde . ' 00:00:00', $hasta . ' 23:59:59'])
            ->sum('monto');

        $this->stats = [
            'total_pedidos' => $totalPedidos,
            'total_ingresos' => $totalIngresos,
            'total_egresos' => $totalEgresos,
            'ganancia_neta' => $totalIngresos - $totalEgresos,
        ];

        $this->dailySummary = Pedido::whereBetween('fecha_pedido', [$desde, $hasta . ' 23:59:59'])
            ->whereIn('estado', $estadosPagados)
            ->select(
                DB::raw('DATE(fecha_pedido) as fecha'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(total) as ingresos')
            )
            ->groupBy(DB::raw('DATE(fecha_pedido)'))
            ->orderBy('fecha')
            ->get()
            ->toArray();
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasRole('admin') || $user->hasRole('cajero');
    }

    public function getView(): string
    {
        return 'filament.pages.reportes-page';
    }
}
