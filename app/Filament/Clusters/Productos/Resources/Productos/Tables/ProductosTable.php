<?php

namespace App\Filament\Clusters\Productos\Resources\Productos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('imagen')
                    ->label('')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(fn() => 'https://ui-avatars.com/api/?name=P&background=e5e7eb&color=6b7280'),

                TextColumn::make('nombre')
                    ->label('Producto')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->sku ? "SKU: {$record->sku}" : null),

                TextColumn::make('categoriaProducto.nombre')
                    ->label('Categoría')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray')
                    ->toggleable(),

                TextColumn::make('marcaProducto.nombre')
                    ->label('Marca')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('unidadMedida.abreviatura')
                    ->label('U. Base')
                    ->badge()
                    ->color('info')
                    ->tooltip(fn($record) => $record->unidadMedida?->nombre),

                TextColumn::make('presentaciones_count')
                    ->label('Present.')
                    ->counts('presentaciones')
                    ->badge()
                    ->color('success')
                    ->suffix(' pres.')
                    ->alignCenter(),

                IconColumn::make('maneja_lotes')
                    ->label('Lotes')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->alignCenter(),

                IconColumn::make('activo')
                    ->label('Activo')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('nombre')
            ->filters([
                SelectFilter::make('categoria_producto_id')
                    ->label('Categoría')
                    ->relationship('categoriaProducto', 'nombre')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('marca_producto_id')
                    ->label('Marca')
                    ->relationship('marcaProducto', 'nombre')
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('maneja_lotes')
                    ->label('Maneja Lotes'),

                TernaryFilter::make('activo')
                    ->label('Activo'),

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
