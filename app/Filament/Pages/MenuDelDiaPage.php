<?php

namespace App\Filament\Pages;

use App\Models\MenuDiario;
use App\Models\Producto;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class MenuDelDiaPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $slug = 'menu-del-dia';

    protected static ?string $title = 'Menú del Día';

    protected static ?string $navigationLabel = 'Menú del Día';

    public ?array $data = [];

    public Collection $menuItems;

    public ?int $editingItemId = null;

    public ?int $editCantidadInicial = null;

    public ?int $editOrden = null;

    public function mount(): void
    {
        $this->form->fill();
        $this->loadMenuItems();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('id_producto')
                    ->label('Producto')
                    ->options(fn () => Producto::where('activo', true)
                        ->whereNotIn('id_producto', MenuDiario::whereDate('fecha', today())->pluck('id_producto'))
                        ->pluck('nombre', 'id_producto'))
                    ->required()
                    ->searchable(),
                TextInput::make('cantidad_inicial')
                    ->label('Cantidad Inicial')
                    ->numeric()
                    ->default(10)
                    ->required(),
                TextInput::make('orden')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
            ])
            ->statePath('data');
    }

    public function agregar(): void
    {
        $data = $this->form->getState();

        $exists = MenuDiario::where('id_producto', $data['id_producto'])
            ->whereDate('fecha', today())
            ->exists();

        if ($exists) {
            Notification::make()
                ->title('Este producto ya está en el menú de hoy')
                ->danger()
                ->send();
            return;
        }

        MenuDiario::create([
            'id_producto' => $data['id_producto'],
            'fecha' => today(),
            'cantidad_inicial' => $data['cantidad_inicial'] ?? 10,
            'orden' => $data['orden'] ?? 0,
        ]);

        $this->form->fill();
        $this->loadMenuItems();

        Notification::make()
            ->title('Producto agregado al menú del día')
            ->success()
            ->send();
    }

    public function startEdit(int $id): void
    {
        $item = MenuDiario::find($id);
        if (!$item) return;

        $this->editingItemId = $id;
        $this->editCantidadInicial = $item->cantidad_inicial;
        $this->editOrden = $item->orden;
    }

    public function saveEdit(int $id): void
    {
        $item = MenuDiario::find($id);
        if (!$item) return;

        $item->update([
            'cantidad_inicial' => $this->editCantidadInicial ?? $item->cantidad_inicial,
            'orden' => $this->editOrden ?? $item->orden,
        ]);

        $this->editingItemId = null;
        $this->editCantidadInicial = null;
        $this->editOrden = null;
        $this->loadMenuItems();

        Notification::make()
            ->title('Menú actualizado')
            ->success()
            ->send();
    }

    public function cancelEdit(): void
    {
        $this->editingItemId = null;
        $this->editCantidadInicial = null;
        $this->editOrden = null;
    }

    public function eliminar(int $id): void
    {
        MenuDiario::find($id)?->delete();
        $this->loadMenuItems();

        Notification::make()
            ->title('Producto eliminado del menú del día')
            ->success()
            ->send();
    }

    public function resetearStock(): void
    {
        $count = MenuDiario::whereDate('fecha', today())->count();

        if ($count === 0) {
            Notification::make()
                ->title('No hay productos en el menú de hoy')
                ->info()
                ->send();
            return;
        }

        MenuDiario::whereDate('fecha', today())->update([
            'cantidad_inicial' => 0,
            'cantidad_vendida' => 0,
        ]);

        $this->loadMenuItems();

        Notification::make()
            ->title("Stock de {$count} productos reseteado a 0")
            ->body('Ahora puede cargar el nuevo stock manualmente.')
            ->success()
            ->send();
    }

    public function generarMenuAutomatico(): void
    {
        $today = today();
        $existingIds = MenuDiario::whereDate('fecha', $today)->pluck('id_producto');

        $productos = Producto::where('activo', true)
            ->whereNotIn('id_producto', $existingIds)
            ->with('categoria')
            ->get();

        if ($productos->isEmpty()) {
            Notification::make()
                ->title('Todos los productos activos ya están en el menú de hoy')
                ->info()
                ->send();
            return;
        }

        $created = 0;
        foreach ($productos as $producto) {
            MenuDiario::create([
                'id_producto' => $producto->id_producto,
                'fecha' => $today,
                'cantidad_inicial' => 10,
                'orden' => $producto->categoria?->id_categoria ?? 0,
            ]);
            $created++;
        }

        $this->loadMenuItems();

        Notification::make()
            ->title("{$created} productos agregados al menú de hoy")
            ->success()
            ->send();
    }

    public function loadMenuItems(): void
    {
        $this->menuItems = MenuDiario::with('producto.categoria')
            ->whereDate('fecha', today())
            ->orderBy('orden')
            ->orderBy('id_menu_diario')
            ->get();
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->can('menu.gestionar');
    }

    public function getView(): string
    {
        return 'filament.pages.menu-del-dia';
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->form($this->makeForm()),
        ];
    }
}
