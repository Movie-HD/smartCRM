<?php

namespace App\Filament\Clusters\Productos\Resources\Productos\RelationManagers;

use App\Models\Lote;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LotesRelationManager extends RelationManager
{
    protected static string $relationship = 'lotes';

    protected static ?string $title = 'Lotes';

    protected static string|BackedEnum|null $icon = Heroicon::Cube;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Lote')
                    ->schema([
                        TextInput::make('numero_lote')
                            ->label('Número de Lote')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Ej: LOT-2024-001'),

                        Select::make('estado')
                            ->label('Estado')
                            ->options([
                                'disponible' => '🟢 Disponible',
                                'cuarentena' => '🟡 En Cuarentena',
                                'vencido' => '🔴 Vencido',
                                'agotado' => '⚫ Agotado',
                            ])
                            ->default('disponible')
                            ->required()
                            ->native(false),
                    ])
                    ->columns(2),

                Section::make('Fechas')
                    ->schema([
                        DatePicker::make('fecha_fabricacion')
                            ->label('Fecha de Fabricación')
                            ->maxDate(now()),

                        DatePicker::make('fecha_vencimiento')
                            ->label('Fecha de Vencimiento')
                            ->afterOrEqual('fecha_fabricacion'),

                        DatePicker::make('fecha_ingreso')
                            ->label('Fecha de Ingreso')
                            ->required()
                            ->default(now()),
                    ])
                    ->columns(3),

                Section::make('Notas')
                    ->schema([
                        Textarea::make('notas')
                            ->label('Notas adicionales')
                            ->rows(2)
                            ->placeholder('Observaciones sobre este lote...')
                            ->columnSpanFull(),
                    ])
                    ->collapsed()
                    ->collapsible(),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Lote')
                    ->schema([
                        TextEntry::make('numero_lote')
                            ->label('Número de Lote')
                            ->weight('bold')
                            ->size('lg'),

                        TextEntry::make('estado')
                            ->label('Estado')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'disponible' => 'success',
                                'cuarentena' => 'warning',
                                'vencido' => 'danger',
                                'agotado' => 'gray',
                                default => 'gray',
                            }),

                        TextEntry::make('fecha_fabricacion')
                            ->label('Fabricación')
                            ->date('d/m/Y')
                            ->placeholder('No registrada'),

                        TextEntry::make('fecha_vencimiento')
                            ->label('Vencimiento')
                            ->date('d/m/Y')
                            ->placeholder('No registrada')
                            ->color(
                                fn($record) =>
                                $record->fecha_vencimiento && $record->fecha_vencimiento->isPast()
                                ? 'danger'
                                : null
                            ),

                        TextEntry::make('fecha_ingreso')
                            ->label('Ingreso')
                            ->date('d/m/Y'),

                        TextEntry::make('notas')
                            ->label('Notas')
                            ->placeholder('Sin notas')
                            ->columnSpanFull(),
                    ])
                    ->columns(5),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('numero_lote')
            ->columns([
                TextColumn::make('numero_lote')
                    ->label('Lote')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('estado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'disponible' => 'success',
                        'cuarentena' => 'warning',
                        'vencido' => 'danger',
                        'agotado' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'disponible' => 'Disponible',
                        'cuarentena' => 'Cuarentena',
                        'vencido' => 'Vencido',
                        'agotado' => 'Agotado',
                        default => $state,
                    }),

                TextColumn::make('fecha_fabricacion')
                    ->label('Fabricación')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('fecha_vencimiento')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(
                        fn($record) =>
                        $record->fecha_vencimiento && $record->fecha_vencimiento->isPast()
                        ? 'danger'
                        : null
                    )
                    ->placeholder('Sin venc.'),

                TextColumn::make('fecha_ingreso')
                    ->label('Ingreso')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('stocks_sum_cantidad')
                    ->label('Stock')
                    ->sum('stocks', 'cantidad')
                    ->numeric(decimalPlaces: 2)
                    ->badge()
                    ->color('info')
                    ->suffix(fn($record) => " {$record->producto?->unidadMedida?->abreviatura}"),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('fecha_vencimiento', 'asc')
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado')
                    ->options([
                        'disponible' => 'Disponible',
                        'cuarentena' => 'Cuarentena',
                        'vencido' => 'Vencido',
                        'agotado' => 'Agotado',
                    ]),

                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nuevo Lote'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Sin lotes')
            ->emptyStateDescription('Este producto aún no tiene lotes registrados.')
            ->emptyStateIcon('heroicon-o-cube')
            ->modifyQueryUsing(fn(Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
