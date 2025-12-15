<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios\Schemas;

use App\Models\ItemServicio;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ItemServicioInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('descripcion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('servicio.id')
                    ->label('Servicio'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (ItemServicio $record): bool => $record->trashed()),
            ]);
    }
}
