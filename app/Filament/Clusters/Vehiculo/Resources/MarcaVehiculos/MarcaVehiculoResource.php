<?php

namespace App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos;

use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Pages\CreateMarcaVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Pages\EditMarcaVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Pages\ListMarcaVehiculos;
use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Schemas\MarcaVehiculoForm;
use App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\Tables\MarcaVehiculosTable;
use App\Filament\Clusters\Vehiculo\VehiculoCluster;
use App\Models\MarcaVehiculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MarcaVehiculoResource extends Resource
{
    protected static ?string $model = MarcaVehiculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = VehiculoCluster::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return MarcaVehiculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarcaVehiculosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Clusters\Vehiculo\Resources\MarcaVehiculos\RelationManagers\ModeloVehiculosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMarcaVehiculos::route('/'),
            'create' => CreateMarcaVehiculo::route('/create'),
            'edit' => EditMarcaVehiculo::route('/{record}/edit'),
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
