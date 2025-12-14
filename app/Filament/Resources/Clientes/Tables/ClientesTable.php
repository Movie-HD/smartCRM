<?php

namespace App\Filament\Resources\Clientes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ClientesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('codigo')
                    ->searchable(),
                TextColumn::make('tipo_documento')
                    ->searchable(),
                TextColumn::make('numero_documento')
                    ->searchable(),
                TextColumn::make('nombre')
                    ->searchable(),
                TextColumn::make('apellidos')
                    ->searchable(),
                TextColumn::make('telefono')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('fecha_nacimiento')
                    ->date()
                    ->sortable(),
                TextColumn::make('genero')
                    ->searchable(),
                TextColumn::make('estado')
                    ->searchable(),
                TextColumn::make('origen')
                    ->searchable(),
                TextColumn::make('potencial')
                    ->searchable(),
                TextColumn::make('prioridad')
                    ->searchable(),
                TextColumn::make('vendedorAsignado.name')
                    ->searchable(),
                TextColumn::make('position')
                    ->searchable(),
                TextColumn::make('total_compras')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('compras_ultimo_mes')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ticket_promedio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('ingreso_total_generado')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('etiqueta_riesgo')
                    ->searchable(),
                TextColumn::make('dias_sin_servicio')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fecha_primera_visita')
                    ->date()
                    ->sortable(),
                TextColumn::make('fecha_primera_compra')
                    ->date()
                    ->sortable(),
                TextColumn::make('fecha_ultima_compra')
                    ->date()
                    ->sortable(),
                TextColumn::make('fecha_ultimo_contacto')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
