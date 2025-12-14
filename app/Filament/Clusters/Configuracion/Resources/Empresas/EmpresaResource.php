<?php

namespace App\Filament\Clusters\Configuracion\Resources\Empresas;

use App\Filament\Clusters\Configuracion\ConfiguracionCluster;
use App\Filament\Clusters\Configuracion\Resources\Empresas\Pages\CreateEmpresa;
use App\Filament\Clusters\Configuracion\Resources\Empresas\Pages\EditEmpresa;
use App\Filament\Clusters\Configuracion\Resources\Empresas\Pages\ListEmpresas;
use App\Filament\Clusters\Configuracion\Resources\Empresas\Schemas\EmpresaForm;
use App\Filament\Clusters\Configuracion\Resources\Empresas\Tables\EmpresasTable;
use App\Models\Empresa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EmpresaResource extends Resource
{
    protected static ?string $model = Empresa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = ConfiguracionCluster::class;

    protected static ?string $recordTitleAttribute = 'razon_social';

    public static function form(Schema $schema): Schema
    {
        return EmpresaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmpresasTable::configure($table);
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
            'index' => ListEmpresas::route('/'),
            'create' => CreateEmpresa::route('/create'),
            'edit' => EditEmpresa::route('/{record}/edit'),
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
