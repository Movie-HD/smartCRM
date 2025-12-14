<?php

namespace App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\VehiculoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVehiculos extends ListRecords
{
    protected static string $resource = VehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
