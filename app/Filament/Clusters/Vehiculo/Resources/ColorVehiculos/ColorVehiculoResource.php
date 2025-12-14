<?php

namespace App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos;

use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Pages\CreateColorVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Pages\EditColorVehiculo;
use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Pages\ListColorVehiculos;
use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Schemas\ColorVehiculoForm;
use App\Filament\Clusters\Vehiculo\Resources\ColorVehiculos\Tables\ColorVehiculosTable;
use App\Filament\Clusters\Vehiculo\VehiculoCluster;
use App\Models\ColorVehiculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ColorVehiculoResource extends Resource
{
    protected static ?string $model = ColorVehiculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = VehiculoCluster::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ColorVehiculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ColorVehiculosTable::configure($table);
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
            'index' => ListColorVehiculos::route('/'),
            'create' => CreateColorVehiculo::route('/create'),
            'edit' => EditColorVehiculo::route('/{record}/edit'),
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
