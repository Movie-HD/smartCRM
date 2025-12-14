<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\ColorVehiculoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditColorVehiculo extends EditRecord
{
    protected static string $resource = ColorVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
