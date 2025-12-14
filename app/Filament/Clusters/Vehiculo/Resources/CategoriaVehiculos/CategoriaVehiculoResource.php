<?php

namespace App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos;

use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Pages\CreateCategoriaVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Pages\EditCategoriaVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Pages\ListCategoriaVehiculos;
use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Schemas\CategoriaVehiculoForm;
use App\Filament\Clusters\Vehiculo\Resources\CategoriaVehiculos\Tables\CategoriaVehiculosTable;
use App\Filament\Clusters\Vehiculo\VehiculoCluster;
use App\Models\CategoriaVehiculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CategoriaVehiculoResource extends Resource
{
    protected static ?string $model = CategoriaVehiculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = VehiculoCluster::class;

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return CategoriaVehiculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriaVehiculosTable::configure($table);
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
            'index' => ListCategoriaVehiculos::route('/'),
            'create' => CreateCategoriaVehiculo::route('/create'),
            'edit' => EditCategoriaVehiculo::route('/{record}/edit'),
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
