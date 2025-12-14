<?php

namespace App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\MarcaVehiculoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMarcaVehiculos extends ListRecords
{
    protected static string $resource = MarcaVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
