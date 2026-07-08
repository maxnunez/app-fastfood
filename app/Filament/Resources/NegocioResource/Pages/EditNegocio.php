<?php

namespace App\Filament\Resources\NegocioResource\Pages;

use App\Filament\Resources\NegocioResource;
use App\Models\Negocio;
use Filament\Resources\Pages\EditRecord;

class EditNegocio extends EditRecord
{
    protected static string $resource = NegocioResource::class;

    public function mount(int | string $record = null): void
    {
        $negocio = $record
            ? Negocio::find($record)
            : Negocio::first();

        if (! $negocio) {
            $negocio = Negocio::create([
                'nombre' => 'Mi Restaurante',
                'color_primario' => '#059669',
                'color_secundario' => '#d97706',
                'color_hover' => '#047857',
                'tema_oscuro' => true,
                'admin_path' => 'admin',
            ]);
        }

        $this->record = $negocio;
        $this->authorizeAccess();
        $this->fillForm();
        $this->previousUrl = url()->previous();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
