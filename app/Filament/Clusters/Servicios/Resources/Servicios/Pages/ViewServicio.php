<?php

namespace App\Filament\Clusters\Servicios\Resources\Servicios\Pages;

use App\Filament\Clusters\Servicios\Resources\Servicios\ServicioResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewServicio extends ViewRecord
{
    protected static string $resource = ServicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
