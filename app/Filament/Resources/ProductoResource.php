<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Models\Producto;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $slug = 'productos';

    protected static ?string $navigationGroup = 'Gestión';

    protected static ?string $modelLabel = 'producto';

    protected static ?string $pluralModelLabel = 'Productos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nombre')
                    ->required()
                    ->maxLength(120)
                    ->label('Nombre'),
                Select::make('id_categoria')
                    ->relationship('categoria', 'nombre')
                    ->required()
                    ->label('Categoría'),
                Textarea::make('descripcion')
                    ->label('Descripción'),
                FileUpload::make('imagen')
                    ->image()
                    ->nullable()
                    ->maxSize(2048)
                    ->directory('productos')
                    ->label('Imagen'),
                TextInput::make('precio')
                    ->numeric()
                    ->prefix('Bs.')
                    ->required()
                    ->label('Precio'),
                Toggle::make('activo')
                    ->default(true)
                    ->label('Activo'),
                Repeater::make('subopciones')
                    ->relationship('subopciones')
                    ->label('Sub-opciones disponibles')
                    ->addActionLabel('Agregar sub-opción')
                    ->schema([
                        Select::make('id_subproducto')
                            ->label('Guarnición')
                            ->options(fn () => \App\Models\Producto::whereHas('categoria', fn ($q) => $q->where('nombre', 'Guarniciones'))
                                ->orWhere('id_categoria', function ($q) {
                                    $q->select('id_categoria')->from('categorias')->where('nombre', 'Guarniciones')->limit(1);
                                })
                                ->pluck('nombre', 'id_producto'))
                            ->required()
                            ->searchable(),
                        Toggle::make('obligatorio')
                            ->label('Obligatorio')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->defaultItems(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable()
                    ->label('Nombre'),
                TextColumn::make('imagen')
                    ->state(fn (Producto $record): string => $record->imagen ? '✅' : '—')
                    ->label('Img'),
                TextColumn::make('categoria.nombre')
                    ->label('Categoría'),
                TextColumn::make('precio')
                    ->money('Bs.')
                    ->label('Precio'),
                IconColumn::make('activo')
                    ->boolean()
                    ->label('Activo'),
                TextColumn::make('subopciones_count')
                    ->counts('subopciones')
                    ->label('Sub-opc.')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Creado'),
            ])
            ->filters([
                SelectFilter::make('id_categoria')
                    ->relationship('categoria', 'nombre')
                    ->label('Categoría'),
                TernaryFilter::make('activo')
                    ->label('Activo'),
            ])
            ->actions([
                \Filament\Tables\Actions\EditAction::make(),
                \Filament\Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }
}
