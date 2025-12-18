<?php

namespace App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages;

use App\Filament\Clusters\Productos\Resources\MarcaProductos\MarcaProductoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMarcaProducto extends EditRecord
{
    protected static string $resource = MarcaProductoResource::class;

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
