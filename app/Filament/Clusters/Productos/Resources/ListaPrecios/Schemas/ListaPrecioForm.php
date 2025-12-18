<?php

namespace App\Filament\Clusters\Productos\Resources\ListaPrecios\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ListaPrecioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                Textarea::make('descripcion')
                    ->columnSpanFull(),
                Toggle::make('es_default')
                    ->required(),
                Toggle::make('activa')
                    ->required(),
            ]);
    }
}
