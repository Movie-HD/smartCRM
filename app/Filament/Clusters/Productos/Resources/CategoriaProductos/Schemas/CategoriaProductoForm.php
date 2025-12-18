<?php

namespace App\Filament\Clusters\Productos\Resources\CategoriaProductos\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoriaProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parent_id')
                    ->relationship('parent', 'id'),
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('slug'),
                Textarea::make('descripcion')
                    ->columnSpanFull(),
                TextInput::make('imagen'),
                TextInput::make('nivel')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('activa')
                    ->required(),
            ]);
    }
}
