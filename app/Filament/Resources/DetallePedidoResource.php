<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DetallePedidoResource\Pages;
use App\Filament\Resources\DetallePedidoResource\RelationManagers;
use App\Models\DetallePedido;
use Filament\Forms;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DetallePedidoResource extends Resource
{
    protected static ?string $model = DetallePedido::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('pedido_id')
                    ->relationship(
                        name: 'pedido',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn ($query) => $query->orderBy('id', 'desc') // 👈 Aquí ordenas
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('producto_id')
                    ->relationship('producto','nombre')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('cantidad')
                    ->integer()
                    ->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pedido.id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('producto.nombre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cantidad')
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListDetallePedidos::route('/'),
            'create' => Pages\CreateDetallePedido::route('/create'),
            'edit' => Pages\EditDetallePedido::route('/{record}/edit'),
        ];
    }
}
