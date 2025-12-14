<?php

namespace App\Filament\Clusters\Configuracion\Resources\Empresas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmpresaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                TextInput::make('ruc'),
                TextInput::make('direccion'),
                TextInput::make('telefono')
                    ->tel(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('logo_url')
                    ->url(),
            ]);
    }
}
