<?php

namespace App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages;

use App\Filament\Clusters\Productos\Resources\MarcaProductos\MarcaProductoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMarcaProductos extends ListRecords
{
    protected static string $resource = MarcaProductoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
