<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos;

use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Pages\CreateModeloVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Pages\EditModeloVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Pages\ListModeloVehiculos;
use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Schemas\ModeloVehiculoForm;
use App\Filament\Clusters\Vehiculo\Resources\ModeloVehiculos\Tables\ModeloVehiculosTable;
use App\Filament\Clusters\Vehiculo\VehiculoCluster;
use App\Models\ModeloVehiculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ModeloVehiculoResource extends Resource
{
    protected static ?string $model = ModeloVehiculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = VehiculoCluster::class;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ModeloVehiculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ModeloVehiculosTable::configure($table);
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
            'index' => ListModeloVehiculos::route('/'),
            'create' => CreateModeloVehiculo::route('/create'),
            'edit' => EditModeloVehiculo::route('/{record}/edit'),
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
