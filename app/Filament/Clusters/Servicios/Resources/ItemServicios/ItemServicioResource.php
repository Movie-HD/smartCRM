<?php

namespace App\Filament\Clusters\Servicios\Resources\ItemServicios;

use App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages\CreateItemServicio;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages\EditItemServicio;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages\ListItemServicios;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Pages\ViewItemServicio;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Schemas\ItemServicioForm;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Schemas\ItemServicioInfolist;
use App\Filament\Clusters\Servicios\Resources\ItemServicios\Tables\ItemServiciosTable;
use App\Filament\Clusters\Servicios\ServiciosCluster;
use App\Models\ItemServicio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ItemServicioResource extends Resource
{
    protected static ?string $model = ItemServicio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ServiciosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ItemServicioForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ItemServicioInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ItemServiciosTable::configure($table);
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
            'index' => ListItemServicios::route('/'),
            'create' => CreateItemServicio::route('/create'),
            'view' => ViewItemServicio::route('/{record}'),
            'edit' => EditItemServicio::route('/{record}/edit'),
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
