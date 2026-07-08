<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CajaResource;
use App\Models\Caja;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AbrirCaja extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $slug = 'abrir-caja';

    protected static ?string $title = 'Abrir Caja';

    protected static ?string $navigationLabel = 'Abrir Caja';

    protected static ?string $navigationGroup = 'Operaciones';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'operador' => auth()->user()->name,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('operador')
                    ->required()
                    ->maxLength(100)
                    ->label('Operador'),
                TextInput::make('monto_inicial')
                    ->numeric()
                    ->required()
                    ->prefix('Bs.')
                    ->label('Monto Inicial'),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();

        Caja::create([
            'operador' => $data['operador'],
            'monto_inicial' => $data['monto_inicial'],
            'fecha_apertura' => now(),
            'total_ingresos' => 0,
            'total_egresos' => 0,
        ]);

        Notification::make()
            ->title('Caja abierta exitosamente')
            ->success()
            ->send();

        $this->redirect(CajaResource::getUrl('index'));
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        if (!$user) return false;
        return $user->hasRole('admin') || $user->hasRole('cajero');
    }

    public function getView(): string
    {
        return 'filament.pages.abrir-caja';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('submit')
                ->label('Abrir Caja')
                ->action('submit')
                ->keyBindings(['mod+s']),
        ];
    }
}
