<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ModeloVehiculoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('marca_vehiculo_id')
                    ->relationship('marcaVehiculo', 'id')
                    ->required(),
                TextInput::make('nombre')
                    ->required(),
            ]);
    }
}
