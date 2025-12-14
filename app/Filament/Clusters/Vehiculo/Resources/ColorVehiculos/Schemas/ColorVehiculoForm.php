<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ColorVehiculoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('codigo_hex'),
            ]);
    }
}
