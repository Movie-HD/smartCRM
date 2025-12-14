<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('codigo'),
                TextInput::make('tipo_documento')
                    ->required()
                    ->default('dni'),
                TextInput::make('numero_documento'),
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('apellidos'),
                TextInput::make('telefono')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                Textarea::make('direccion')
                    ->columnSpanFull(),
                DatePicker::make('fecha_nacimiento'),
                TextInput::make('genero'),
                TextInput::make('estado')
                    ->required()
                    ->default('curioso'),
                TextInput::make('origen')
                    ->required()
                    ->default('directo'),
                TextInput::make('potencial')
                    ->required()
                    ->default('medio'),
                TextInput::make('prioridad')
                    ->required()
                    ->default('media'),
                Select::make('vendedor_asignado_id')
                    ->relationship('vendedorAsignado', 'name'),
                TextInput::make('position')
                    ->required(),
                TextInput::make('total_compras')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('compras_ultimo_mes')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('ticket_promedio')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('ingreso_total_generado')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('etiqueta_riesgo')
                    ->required()
                    ->default('ninguno'),
                TextInput::make('dias_sin_servicio')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('fecha_primera_visita'),
                DatePicker::make('fecha_primera_compra'),
                DatePicker::make('fecha_ultima_compra'),
                DateTimePicker::make('fecha_ultimo_contacto'),
                Textarea::make('notas_internas')
                    ->columnSpanFull(),
                Textarea::make('preferencias')
                    ->columnSpanFull(),
            ]);
    }
}
