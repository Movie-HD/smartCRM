<?php

namespace App\Filament\Clusters\Productos\Resources\UnidadMedidas;

use App\Filament\Clusters\Productos\ProductosCluster;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Pages\CreateUnidadMedida;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Pages\EditUnidadMedida;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Pages\ListUnidadMedidas;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Pages\ViewUnidadMedida;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Schemas\UnidadMedidaForm;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Schemas\UnidadMedidaInfolist;
use App\Filament\Clusters\Productos\Resources\UnidadMedidas\Tables\UnidadMedidasTable;
use App\Models\UnidadMedida;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UnidadMedidaResource extends Resource
{
    protected static ?string $model = UnidadMedida::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ProductosCluster::class;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return UnidadMedidaForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UnidadMedidaInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UnidadMedidasTable::configure($table);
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
            'index' => ListUnidadMedidas::route('/'),
            'create' => CreateUnidadMedida::route('/create'),
            'view' => ViewUnidadMedida::route('/{record}'),
            'edit' => EditUnidadMedida::route('/{record}/edit'),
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
