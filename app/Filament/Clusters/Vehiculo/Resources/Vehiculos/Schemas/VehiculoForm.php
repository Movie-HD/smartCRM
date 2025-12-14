<?php

namespace App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VehiculoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cliente_id')
                    ->relationship('cliente', 'id')
                    ->required(),
                TextInput::make('marca_vehiculo_id')
                    ->required()
                    ->numeric(),
                Select::make('modelo_vehiculo_id')
                    ->relationship('modeloVehiculo', 'id')
                    ->required(),
                Select::make('categoria_vehiculo_id')
                    ->relationship('categoriaVehiculo', 'id')
                    ->required(),
                TextInput::make('placa')
                    ->required(),
                TextInput::make('anio')
                    ->numeric(),
                TextInput::make('kilometraje')
                    ->numeric(),
                Toggle::make('es_principal')
                    ->required(),
                DatePicker::make('fecha_ultimo_servicio'),
            ]);
    }
}
