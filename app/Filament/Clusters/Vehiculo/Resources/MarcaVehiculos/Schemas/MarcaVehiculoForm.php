<?php

namespace App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MarcaVehiculoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('logo'),
            ]);
    }
}
