<?php

namespace App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\CategoriaVehiculoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoriaVehiculos extends ListRecords
{
    protected static string $resource = CategoriaVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
