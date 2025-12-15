<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages;

use App\Filament\Clusters\Servicios\Resources\ItemServicios\ItemServicioResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditItemServicio extends EditRecord
{
    protected static string $resource = ItemServicioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
