<?php

namespace App\Filament\Clusters\Productos\Resources\UnidadMedidas\Pages;

use App\Filament\Clusters\Productos\Resources\UnidadMedidas\UnidadMedidaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUnidadMedidas extends ListRecords
{
    protected static string $resource = UnidadMedidaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
