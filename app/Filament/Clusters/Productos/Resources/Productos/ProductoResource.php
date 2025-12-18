<?php

namespace App\Filament\Clusters\Productos\Resources\Productos;

use App\Filament\Clusters\Productos\ProductosCluster;
use App\Filament\Clusters\Productos\Resources\Productos\Pages\CreateProducto;
use App\Filament\Clusters\Productos\Resources\Productos\Pages\EditProducto;
use App\Filament\Clusters\Productos\Resources\Productos\Pages\ListProductos;
use App\Filament\Clusters\Productos\Resources\Productos\Pages\ViewProducto;
use App\Filament\Clusters\Productos\Resources\Productos\Schemas\ProductoForm;
use App\Filament\Clusters\Productos\Resources\Productos\Schemas\ProductoInfolist;
use App\Filament\Clusters\Productos\Resources\Productos\Tables\ProductosTable;
use App\Models\Producto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ProductosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return ProductoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Clusters\Productos\Resources\Productos\RelationManagers\LotesRelationManager::class,
            \App\Filament\Clusters\Productos\Resources\Productos\RelationManagers\StocksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductos::route('/'),
            'create' => CreateProducto::route('/create'),
            'view' => ViewProducto::route('/{record}'),
            'edit' => EditProducto::route('/{record}/edit'),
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
