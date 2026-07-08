<?php

namespace App\Filament\Resources\NegocioResource\Pages;

use App\Filament\Resources\NegocioResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNegocio extends CreateRecord
{
    protected static string $resource = NegocioResource::class;

    protected function getRedirectUrl(): string
    {
        return NegocioResource::getUrl('edit', ['record' => $this->record]);
    }
}
