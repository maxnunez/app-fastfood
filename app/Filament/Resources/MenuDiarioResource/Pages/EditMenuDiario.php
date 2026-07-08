<?php

namespace App\Filament\Resources\MenuDiarioResource\Pages;

use App\Filament\Resources\MenuDiarioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMenuDiario extends EditRecord
{
    protected static string $resource = MenuDiarioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
