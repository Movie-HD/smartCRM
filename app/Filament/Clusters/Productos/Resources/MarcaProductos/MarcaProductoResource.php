<?php

namespace App\Filament\Clusters\Productos\Resources\MarcaProductos;

use App\Filament\Clusters\Productos\ProductosCluster;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages\CreateMarcaProducto;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages\EditMarcaProducto;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages\ListMarcaProductos;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Pages\ViewMarcaProducto;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Schemas\MarcaProductoForm;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Schemas\MarcaProductoInfolist;
use App\Filament\Clusters\Productos\Resources\MarcaProductos\Tables\MarcaProductosTable;
use App\Models\MarcaProducto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MarcaProductoResource extends Resource
{
    protected static ?string $model = MarcaProducto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ProductosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return MarcaProductoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MarcaProductoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarcaProductosTable::configure($table);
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
            'index' => ListMarcaProductos::route('/'),
            'create' => CreateMarcaProducto::route('/create'),
            'view' => ViewMarcaProducto::route('/{record}'),
            'edit' => EditMarcaProducto::route('/{record}/edit'),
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
