<?php

namespace App\Filament\Clusters\Productos\Resources\Productos\Schemas;

use Filament\Forms\Components\{FileUpload, Repeater, Repeater\TableColumn, Select, TextInput, Textarea, Toggle, ToggleButtons};
use Filament\Schemas\Components\{Section, Fieldset, FusedGroup, Html};
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Schema;

class ProductoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // INFORMACIÓN BÁSICA
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Section::make('Información del Producto')
                    ->schema([
                        TextInput::make('nombre')
                            ->label('Nombre del Producto')
                            ->required()
                            ->maxLength(150)
                            ->placeholder('Ej: Aceite Castrol 5W-30')
                            ->columnSpanFull(),

                        Section::make('Descripción e Imagen')
                            ->schema([
                                Textarea::make('descripcion')
                                    ->label('Descripción')
                                    ->rows(2)
                                    ->placeholder('Descripción detallada del producto...')
                                    ->columnSpanFull(),

                                FileUpload::make('imagen')
                                    ->label('Imagen del Producto')
                                    ->image()
                                    ->imageEditor()
                                    ->directory('productos')
                                    ->maxSize(2048),
                            ])
                            ->secondary()
                            ->compact()
                            ->columnSpanFull()
                            ->collapsed()
                            ->collapsible(),

                        Section::make('Clasificación')
                            ->schema([
                                Select::make('categoria_producto_id')
                                    ->label('Categoría')
                                    ->relationship('categoriaProducto', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        TextInput::make('nombre')
                                            ->required()
                                            ->maxLength(100),
                                        Select::make('parent_id')
                                            ->label('Categoría Padre')
                                            ->relationship('parent', 'nombre')
                                            ->searchable()
                                            ->preload(),
                                        Textarea::make('descripcion')
                                            ->rows(2),
                                    ]),

                                Select::make('marca_producto_id')
                                    ->label('Marca')
                                    ->relationship('marcaProducto', 'nombre')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        TextInput::make('nombre')
                                            ->required()
                                            ->maxLength(100),
                                    ]),

                                Select::make('unidad_medida_id')
                                    ->label('Unidad Base')
                                    ->relationship('unidadMedida', 'nombre')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Unidad base para stock interno (Ej: Litro)')
                                    ->createOptionForm([
                                        TextInput::make('nombre')
                                            ->required()
                                            ->maxLength(50)
                                            ->placeholder('Ej: Litro'),
                                        TextInput::make('abreviatura')
                                            ->required()
                                            ->maxLength(10)
                                            ->placeholder('Ej: L'),
                                        Toggle::make('permite_fracciones')
                                            ->label('¿Permite fracciones?'),
                                    ]),

                                Toggle::make('maneja_lotes')
                                    ->label('Maneja Lotes')
                                    ->helperText('¿Requiere control de lotes y vencimiento?')
                                    ->default(false),
                            ])
                            ->secondary()
                            ->compact()
                            ->columns(4),
                    ])
                    ->compact()
                    ->columnSpanFull(),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // CLASIFICACIÓN Y CONFIGURACIÓN
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━


                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // PRESENTACIONES (Ahora con stock y fraccionable)
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                Repeater::make('presentaciones')
                    ->belowLabel('Agregamos presentaciones para tener stock y fraccionar')
                    ->relationship('presentaciones')
                    ->schema([
                        // ── Columna 1: Identificación ──
                        Fieldset::make('Identificación')
                            ->schema([
                                TextInput::make('nombre')
                                    ->label('Nombre')
                                    ->required()
                                    ->maxLength(100)
                                    ->placeholder('Ej: Caja x12, Galón'),

                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->maxLength(50)
                                    ->placeholder('SKU específico'),

                                TextInput::make('codigo_barras')
                                    ->label('Código Barras')
                                    ->maxLength(50)
                                    ->placeholder('EAN/UPC'),
                            ])
                            ->columns(3)
                            ->columnSpan(2),

                        // ── Columna 3: Control de Stock ──
                        Fieldset::make('Control de Stock')
                            ->schema([
                                TextInput::make('stock_minimo')
                                    ->label('Mínimo')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->placeholder('0'),

                                TextInput::make('punto_reorden')
                                    ->label('Reorden')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->placeholder('0'),

                                TextInput::make('stock_maximo')
                                    ->label('Máximo')
                                    ->numeric()
                                    ->minValue(0)
                                    ->placeholder('∞'),
                            ])
                            ->columns(3)
                            ->columnSpan(2),

                        // ── Columna 2: Conversión ──
                        Fieldset::make('Conversión')
                            ->schema([
                                Select::make('unidad_medida_id')
                                    ->label('Unidad Venta')
                                    ->relationship('unidadMedida', 'abreviatura')
                                    ->required()
                                    ->native(false)
                                    ->preload()
                                    ->helperText('Ej: Caja, Galón'),

                                TextInput::make('factor_conversion')
                                    ->label('Factor')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->step(0.0001)
                                    ->helperText('Cuántas unidades base'),

                                ToggleButtons::make('es_fraccionable')
                                    ->label('¿Fraccionable?')
                                    ->boolean()
                                    ->inline()
                                    ->default(false)
                                    ->helperText('¿Vender 0.5?'),

                                ToggleButtons::make('es_default')
                                    ->label('¿Principal?')
                                    ->boolean()
                                    ->inline()
                                    ->default(false),
                            ])
                            ->columns(4)
                            ->columnSpanFull(),



                        // ── Repeater de Precios ──
                        Repeater::make('precioProductos')
                            ->relationship('precioProductos')
                            ->label('Precios por Lista')
                            ->table([
                                TableColumn::make('Lista Precio'),
                                TableColumn::make('Sucursal'),
                                TableColumn::make('precio'),
                                TableColumn::make('costo'),
                            ])
                            ->schema([
                                Select::make('lista_precio_id')
                                    ->relationship('listaPrecio', 'nombre')
                                    ->required()
                                    ->preload()
                                    ->searchable()
                                    ->createOptionForm([
                                        TextInput::make('nombre')
                                            ->required()
                                            ->maxLength(100),
                                    ])
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                Select::make('sucursal_id')
                                    ->relationship('sucursal', 'nombre')
                                    ->preload()
                                    ->searchable()
                                    ->placeholder('Todas'),

                                TextInput::make('precio')
                                    ->numeric()
                                    ->required()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix('S/'),

                                TextInput::make('costo')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->prefix('S/')
                                    ->placeholder('Opc.'),
                            ])
                            ->defaultItems(0)
                            ->addActionLabel('+ Precio')
                            ->compact()
                            ->columnSpanFull(),
                    ])
                    ->columns(4)
                    ->defaultItems(1)
                    ->addActionLabel('➕ Agregar Presentación')
                    ->reorderableWithButtons()
                    ->collapsible()
                    ->itemLabel(
                        fn(array $state) =>
                        isset($state['nombre']) && $state['nombre']
                        ? "{$state['nombre']} (x{$state['factor_conversion']})"
                        : 'Nueva presentación'
                    )
                    ->columnSpanFull(),

                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
                // IMAGEN
                // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

            ]);
    }
}
