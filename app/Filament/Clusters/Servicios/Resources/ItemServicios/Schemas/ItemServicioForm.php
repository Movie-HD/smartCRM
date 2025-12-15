<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ItemServicioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Item')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Ej: Cambio de aceite'),

                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3)
                            ->placeholder('Describe brevemente este item...'),
                    ])
                    ->columns(1),

                Section::make('⏱️ Tiempos por Categoría de Vehículo')
                    ->schema([
                        Repeater::make('tiempoServicios')
                            ->relationship('tiempoServicios')
                            ->schema([
                                Select::make('categoria_vehiculo_id')
                                    ->label('Categoría de Vehículo')
                                    ->relationship('categoriaVehiculo', 'nombre')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                TextInput::make('duracion_minutos')
                                    ->label('Duración')
                                    ->numeric()
                                    ->required()
                                    ->suffix('minutos')
                                    ->minValue(1)
                                    ->step(5)
                                    ->helperText('Tiempo estimado para realizar este item'),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Agregar Categoría')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state) =>
                                isset($state['categoria_vehiculo_id']) && isset($state['duracion_minutos'])
                                ? \App\Models\CategoriaVehiculo::find($state['categoria_vehiculo_id'])?->nombre . ": {$state['duracion_minutos']} min"
                                : 'Nueva categoría'
                            )
                            ->columnSpanFull(),
                    ])
                    ->description('Define el tiempo estimado para cada tipo de vehículo'),
            ]);
    }
}
