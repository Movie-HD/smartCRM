<?php

namespace App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages;

use App\Filament\Clusters\Productos\Resources\MarcaProductos\MarcaProductoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMarcaProducto extends ViewRecord
{
    protected static string $resource = MarcaProductoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
