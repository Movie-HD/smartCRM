<?php

namespace App\Filament\Clusters\Productos\Resources\ListaPrecios;

use App\Filament\Clusters\Productos\ProductosCluster;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Pages\CreateListaPrecio;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Pages\EditListaPrecio;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Pages\ListListaPrecios;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Pages\ViewListaPrecio;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Schemas\ListaPrecioForm;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Schemas\ListaPrecioInfolist;
use App\Filament\Clusters\Productos\Resources\ListaPrecios\Tables\ListaPreciosTable;
use App\Models\ListaPrecio;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ListaPrecioResource extends Resource
{
    protected static ?string $model = ListaPrecio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ProductosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ListaPrecioForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ListaPrecioInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ListaPreciosTable::configure($table);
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
            'index' => ListListaPrecios::route('/'),
            'create' => CreateListaPrecio::route('/create'),
            'view' => ViewListaPrecio::route('/{record}'),
            'edit' => EditListaPrecio::route('/{record}/edit'),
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
