<?php

namespace App\Filament\Clusters\Servicios\Resources\Servicios\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServicioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información Básica')
                    ->schema([
                        Select::make('tipo_servicio_id')
                            ->label('Tipo de Servicio')
                            ->relationship('tipoServicio', 'nombre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('nombre')
                                    ->required()
                                    ->maxLength(100),
                                Textarea::make('descripcion')
                                    ->rows(3),
                            ]),

                        TextInput::make('nombre')
                            ->label('Nombre del Servicio')
                            ->required()
                            ->maxLength(200)
                            ->placeholder('Ej: Mantenimiento 10,000 km'),
                    ])
                    ->columns(2),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // ✅ AQUÍ USA ModalTableSelect
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Items del Servicio')
                    ->schema([
                        ModalTableSelect::make('itemServicios')
                            ->relationship('itemServicios', 'nombre')
                            ->multiple()
                            ->label('Seleccionar Items')
                            ->tableConfiguration(\App\Filament\Tables\ItemServicioTable::class)
                            ->selectAction(
                                fn(\Filament\Actions\Action $action) => $action
                                    ->label('🔍 Seleccionar Items del Servicio')
                                    ->modalHeading('Selecciona los items que incluye este servicio')
                                    ->modalDescription('Puedes buscar, filtrar y seleccionar múltiples items')
                                    ->modalWidth('6xl')
                                    ->modalSubmitActionLabel('Confirmar Selección')
                                    ->color('primary')
                                    ->icon('heroicon-o-squares-plus')
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn($record) =>
                                "{$record->nombre}" . ($record->descripcion ? " - {$record->descripcion}" : '')
                            )
                            ->badge()
                            ->badgeColor('primary')
                            ->required()
                            ->minItems(1)
                            ->helperText('Selecciona al menos un item para este servicio')
                            ->columnSpanFull(),
                    ])
                    ->description('Configura qué items incluye este servicio'),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // PRECIOS POR CATEGORÍA
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Precios por Categoría de Vehículo')
                    ->schema([
                        Repeater::make('precioServicios')
                            ->relationship('precioServicios')
                            ->schema([
                                Select::make('categoria_vehiculo_id')
                                    ->label('Categoría')
                                    ->relationship('categoriaVehiculo', 'nombre')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                TextInput::make('precio')
                                    ->label('Precio')
                                    ->numeric()
                                    ->required()
                                    ->prefix('S/')
                                    ->minValue(0)
                                    ->step(0.01),

                                Select::make('divisa_id')
                                    ->label('Divisa')
                                    ->relationship('divisa', 'codigo')
                                    ->default(1) // Asumiendo que 1 = PEN
                                    ->required()
                                    ->preload()
                                    ->createOptionForm([                // modal rápido
                                        TextInput::make('codigo')
                                            ->label('Código ISO (USD, MXN…)'),
                                        TextInput::make('nombre')
                                            ->label('Nombre de la divisa'),
                                        TextInput::make('simbolo')
                                            ->label('Símbolo ($, €, ₡ …)'),
                                    ]),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->addActionLabel('Agregar Precio')
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(
                                fn(array $state) =>
                                isset($state['categoria_vehiculo_id'])
                                ? \App\Models\CategoriaVehiculo::find($state['categoria_vehiculo_id'])?->nombre
                                : 'Nueva categoría'
                            )
                            ->columnSpanFull(),
                    ])
                    ->description('Define el precio del servicio para cada tipo de vehículo'),
            ]);
    }
}
