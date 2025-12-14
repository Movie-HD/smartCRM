<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\ModeloVehiculoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditModeloVehiculo extends EditRecord
{
    protected static string $resource = ModeloVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
