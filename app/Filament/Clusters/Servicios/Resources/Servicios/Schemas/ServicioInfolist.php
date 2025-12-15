<?php

namespace App\Filament\Clusters\Servicios\Resources\Servicios\Schemas;

use App\Models\Servicio;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ServicioInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('tipoServicio.id')
                    ->label('Tipo servicio'),
                TextEntry::make('nombre'),
                TextEntry::make('descripcion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Servicio $record): bool => $record->trashed()),
            ]);
    }
}
