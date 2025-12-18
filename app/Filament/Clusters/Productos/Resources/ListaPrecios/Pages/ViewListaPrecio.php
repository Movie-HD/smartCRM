<?php

namespace App\Filament\Clusters\Productos\Resources\ListaPrecios\Pages;

use App\Filament\Clusters\Productos\Resources\ListaPrecios\ListaPrecioResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewListaPrecio extends ViewRecord
{
    protected static string $resource = ListaPrecioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
