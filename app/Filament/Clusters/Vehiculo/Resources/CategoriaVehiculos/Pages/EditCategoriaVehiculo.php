<?php

namespace App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Pages;

use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\CategoriaVehiculoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoriaVehiculo extends EditRecord
{
    protected static string $resource = CategoriaVehiculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
