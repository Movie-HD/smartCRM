<?php

namespace App\Filament\Clusters\Productos\Resources\Productos\RelationManagers;

use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class StocksRelationManager extends RelationManager
{
    protected static string $relationship = 'stocks';

    protected static ?string $title = 'Stock por Almacén';

    protected static string|BackedEnum|null $icon = Heroicon::CubeTransparent;

    public static function canViewForRecord($ownerRecord, string $pageClass): bool
    {
        return true;
    }

    public function isReadOnly(): bool
    {
        return true;
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('presentacion.nombre')
                    ->label('Presentación')
                    ->weight('bold'),

                TextEntry::make('almacen.nombre')
                    ->label('Almacén')
                    ->badge()
                    ->color('primary'),

                TextEntry::make('ubicacion.codigo')
                    ->label('Ubicación')
                    ->placeholder('Sin ubicación'),

                TextEntry::make('lote.numero_lote')
                    ->label('Lote')
                    ->badge()
                    ->color('info')
                    ->placeholder('Sin lote'),

                TextEntry::make('cantidad')
                    ->label('Cantidad')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(fn($record) => " {$record->presentacion?->unidadMedida?->abreviatura}"),

                TextEntry::make('cantidad_reservada')
                    ->label('Reservada')
                    ->numeric(decimalPlaces: 2)
                    ->color('warning'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('presentacion.nombre')
                    ->label('Presentación')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => "Factor: x{$record->presentacion?->factor_conversion}"),

                TextColumn::make('almacen.nombre')
                    ->label('Almacén')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('ubicacion.codigo')
                    ->label('Ubicación')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('lote.numero_lote')
                    ->label('Lote')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),

                TextColumn::make('cantidad')
                    ->label('Cantidad')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->suffix(fn($record) => " {$record->presentacion?->unidadMedida?->abreviatura}")
                    ->color(
                        fn($record) =>
                        $record->cantidad <= 0 ? 'danger' :
                        ($record->cantidad <= ($record->presentacion?->stock_minimo ?? 0) ? 'warning' : 'success')
                    )
                    ->weight('bold'),

                TextColumn::make('cantidad_reservada')
                    ->label('Reservada')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->color('warning')
                    ->placeholder('0'),

                TextColumn::make('disponible')
                    ->label('Disponible')
                    ->getStateUsing(fn($record) => $record->cantidad - $record->cantidad_reservada)
                    ->numeric(decimalPlaces: 2)
                    ->suffix(fn($record) => " {$record->presentacion?->unidadMedida?->abreviatura}")
                    ->color('info'),
            ])
            ->groups([
                Group::make('almacen.nombre')
                    ->label('Almacén')
                    ->collapsible(),

                Group::make('presentacion.nombre')
                    ->label('Presentación')
                    ->collapsible(),
            ])
            ->defaultGroup('almacen.nombre')
            ->filters([
                SelectFilter::make('almacen_id')
                    ->label('Almacén')
                    ->relationship('almacen', 'nombre')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('presentacion_id')
                    ->label('Presentación')
                    ->relationship('presentacion', 'nombre')
                    ->searchable()
                    ->preload(),
            ])
            ->emptyStateHeading('Sin stock registrado')
            ->emptyStateDescription('Este producto aún no tiene stock en ningún almacén.')
            ->emptyStateIcon('heroicon-o-cube-transparent');
    }
}
