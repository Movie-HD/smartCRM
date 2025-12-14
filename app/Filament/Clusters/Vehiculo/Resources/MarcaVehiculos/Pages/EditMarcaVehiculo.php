<?php

namespace App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\MarcaVehiculoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditMarcaVehiculo extends EditRecord
{
    protected static string $resource = MarcaVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
