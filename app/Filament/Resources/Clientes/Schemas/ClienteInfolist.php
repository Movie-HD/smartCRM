<?php

namespace App\Filament\Resources\Clientes\Schemas;

use App\Models\Cliente;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ClienteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('codigo')
                    ->placeholder('-'),
                TextEntry::make('tipo_documento'),
                TextEntry::make('numero_documento')
                    ->placeholder('-'),
                TextEntry::make('nombre'),
                TextEntry::make('apellidos')
                    ->placeholder('-'),
                TextEntry::make('telefono'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('direccion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('fecha_nacimiento')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('genero')
                    ->placeholder('-'),
                TextEntry::make('estado'),
                TextEntry::make('origen'),
                TextEntry::make('potencial'),
                TextEntry::make('prioridad'),
                TextEntry::make('vendedorAsignado.name')
                    ->label('Vendedor asignado')
                    ->placeholder('-'),
                TextEntry::make('position'),
                TextEntry::make('total_compras')
                    ->numeric(),
                TextEntry::make('compras_ultimo_mes')
                    ->numeric(),
                TextEntry::make('ticket_promedio')
                    ->numeric(),
                TextEntry::make('ingreso_total_generado')
                    ->numeric(),
                TextEntry::make('etiqueta_riesgo'),
                TextEntry::make('dias_sin_servicio')
                    ->numeric(),
                TextEntry::make('fecha_primera_visita')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('fecha_primera_compra')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('fecha_ultima_compra')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('fecha_ultimo_contacto')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('notas_internas')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('preferencias')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Cliente $record): bool => $record->trashed()),
            ]);
    }
}
