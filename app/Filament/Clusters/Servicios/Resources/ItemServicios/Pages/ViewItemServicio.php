<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages;

use App\Filament\Clusters\Servicios\Resources\ItemServicios\ItemServicioResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewItemServicio extends ViewRecord
{
    protected static string $resource = ItemServicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
