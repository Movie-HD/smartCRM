<?php

namespace App\Filament\Clusters\Productos\Resources\MarcaProductos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MarcaProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('logo'),
                Toggle::make('activa')
                    ->required(),
            ]);
    }
}
