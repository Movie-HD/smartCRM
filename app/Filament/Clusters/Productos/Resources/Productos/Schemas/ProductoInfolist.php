<?php

namespace App\Filament\Clusters\Productos\Resources\Productos\Schemas;

use App\Models\Producto;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProductoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // INFORMACIÓN PRINCIPAL
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Información del Producto')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                ImageEntry::make('imagen')
                                    ->label('')
                                    ->circular()
                                    ->size(80)
                                    ->defaultImageUrl(fn() => 'https://ui-avatars.com/api/?name=P&background=e5e7eb&color=6b7280&size=80'),

                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('nombre')
                                            ->label('Producto')
                                            ->size('lg')
                                            ->weight('bold'),

                                        TextEntry::make('sku')
                                            ->label('SKU')
                                            ->badge()
                                            ->color('gray')
                                            ->placeholder('Sin SKU'),
                                    ])
                                    ->columnSpan(3),
                            ]),

                        TextEntry::make('descripcion')
                            ->label('Descripción')
                            ->placeholder('Sin descripción')
                            ->columnSpanFull(),
                    ]),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // CLASIFICACIÓN
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Clasificación')
                    ->schema([
                        TextEntry::make('categoriaProducto.nombre')
                            ->label('Categoría')
                            ->badge()
                            ->color('primary')
                            ->placeholder('Sin categoría'),

                        TextEntry::make('marcaProducto.nombre')
                            ->label('Marca')
                            ->placeholder('Sin marca'),

                        TextEntry::make('unidadMedida.nombre')
                            ->label('Unidad Base')
                            ->badge()
                            ->color('info')
                            ->suffix(fn($record) => " ({$record->unidadMedida?->abreviatura})"),

                        IconEntry::make('maneja_lotes')
                            ->label('Maneja Lotes')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('gray'),

                        IconEntry::make('activo')
                            ->label('Activo')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                    ])
                    ->columns(5),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // PRESENTACIONES
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Presentaciones')
                    ->schema([
                        RepeatableEntry::make('presentaciones')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('nombre')
                                    ->label('Presentación')
                                    ->weight('bold'),

                                TextEntry::make('sku')
                                    ->label('SKU')
                                    ->badge()
                                    ->color('gray')
                                    ->placeholder('-'),

                                TextEntry::make('unidadMedida.abreviatura')
                                    ->label('Unidad')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('factor_conversion')
                                    ->label('Factor')
                                    ->numeric(decimalPlaces: 4)
                                    ->prefix('x'),

                                IconEntry::make('es_fraccionable')
                                    ->label('Fracc.')
                                    ->boolean(),

                                IconEntry::make('es_default')
                                    ->label('Principal')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-star')
                                    ->falseIcon('heroicon-o-minus')
                                    ->trueColor('warning'),

                                TextEntry::make('stock_minimo')
                                    ->label('Stock Mín')
                                    ->numeric()
                                    ->badge()
                                    ->color('danger'),

                                TextEntry::make('stock_maximo')
                                    ->label('Stock Máx')
                                    ->numeric()
                                    ->badge()
                                    ->color('success')
                                    ->placeholder('∞'),

                                TextEntry::make('punto_reorden')
                                    ->label('Reorden')
                                    ->numeric()
                                    ->badge()
                                    ->color('warning'),
                            ])
                            ->columns(9)
                            ->columnSpanFull(),
                    ])
                    ->description('Formas de vender este producto'),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // FECHAS
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Información del Sistema')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Creado')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Actualizado')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('deleted_at')
                            ->label('Eliminado')
                            ->dateTime('d/m/Y H:i')
                            ->visible(fn(Producto $record): bool => $record->trashed()),
                    ])
                    ->columns(3)
                    ->collapsed()
                    ->collapsible(),
            ]);
    }
}
