<?php

namespace App\Filament\Clusters\Servicios\Resources\Servicios;

use App\Filament\Clusters\Servicios\Resources\Servicios\Pages\CreateServicio;
use App\Filament\Clusters\Servicios\Resources\Servicios\Pages\EditServicio;
use App\Filament\Clusters\Servicios\Resources\Servicios\Pages\ListServicios;
use App\Filament\Clusters\Servicios\Resources\Servicios\Pages\ViewServicio;
use App\Filament\Clusters\Servicios\Resources\Servicios\Schemas\ServicioForm;
use App\Filament\Clusters\Servicios\Resources\Servicios\Schemas\ServicioInfolist;
use App\Filament\Clusters\Servicios\Resources\Servicios\Tables\ServiciosTable;
use App\Filament\Clusters\Servicios\ServiciosCluster;
use App\Models\Servicio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServicioResource extends Resource
{
    protected static ?string $model = Servicio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ServiciosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ServicioForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ServicioInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiciosTable::configure($table);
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
            'index' => ListServicios::route('/'),
            'create' => CreateServicio::route('/create'),
            'view' => ViewServicio::route('/{record}'),
            'edit' => EditServicio::route('/{record}/edit'),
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
