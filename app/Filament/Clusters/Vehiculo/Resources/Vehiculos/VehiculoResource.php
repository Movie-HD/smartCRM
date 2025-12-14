<?php

namespace App\Filament\Clusters\Vehiculo\Resources\Vehiculos;

use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Pages\CreateVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Pages\EditVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Pages\ListVehiculos;
use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Schemas\VehiculoForm;
use App\Filament\Clusters\Vehiculo\Resources\Vehiculos\Tables\VehiculosTable;
use App\Filament\Clusters\Vehiculo\VehiculoCluster;
use App\Models\Vehiculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehiculoResource extends Resource
{
    protected static ?string $model = Vehiculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = VehiculoCluster::class;

    protected static ?string $recordTitleAttribute = 'placa';

    public static function form(Schema $schema): Schema
    {
        return VehiculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VehiculosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVehiculos::route('/'),
            'create' => CreateVehiculo::route('/create'),
            'edit' => EditVehiculo::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
