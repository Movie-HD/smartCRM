<?php

namespace App\Filament\Clusters\Productos\Resources\UnidadMedidas\Schemas;

use App\Models\UnidadMedida;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UnidadMedidaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nombre'),
                TextEntry::make('abreviatura'),
                IconEntry::make('permite_fracciones')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (UnidadMedida $record): bool => $record->trashed()),
            ]);
    }
}
