<?php

namespace App\Filament\Resources\MenuDiarioResource\Pages;

use App\Filament\Resources\MenuDiarioResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMenuDiarios extends ListRecords
{
    protected static string $resource = MenuDiarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Nuevo Menú'),
        ];
    }
}
