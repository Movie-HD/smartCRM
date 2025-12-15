<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages;

use App\Filament\Clusters\Servicios\Resources\ItemServicios\ItemServicioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListItemServicios extends ListRecords
{
    protected static string $resource = ItemServicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
