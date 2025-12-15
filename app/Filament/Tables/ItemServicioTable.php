<?php

namespace App\Filament\Tables;

use App\Models\ItemServicio;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;

class ItemServicioTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => ItemServicio::query())
            ->columns([
                TextColumn::make('nombre')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('tiemposServicios.duracion_minutos')
                    ->label('Tiempos Config.')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state ? "{$state} min" : 'Sin configurar')
                    ->color(fn($state) => $state ? 'success' : 'warning')
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
