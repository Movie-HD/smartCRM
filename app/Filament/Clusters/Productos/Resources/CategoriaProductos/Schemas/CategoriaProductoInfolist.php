<?php

namespace App\Filament\Clusters\Productos\Resources\CategoriaProductos\Schemas;

use App\Models\CategoriaProducto;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoriaProductoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('parent.id')
                    ->label('Parent')
                    ->placeholder('-'),
                TextEntry::make('nombre'),
                TextEntry::make('slug')
                    ->placeholder('-'),
                TextEntry::make('descripcion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('imagen')
                    ->placeholder('-'),
                TextEntry::make('nivel')
                    ->numeric(),
                IconEntry::make('activa')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (CategoriaProducto $record): bool => $record->trashed()),
            ]);
    }
}
