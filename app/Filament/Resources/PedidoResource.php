<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PedidoResource\Pages;
use App\Filament\Resources\PedidoResource\RelationManagers;
use App\Models\Pedido;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\FileUpload;
class PedidoResource extends Resource
{
    protected static ?string $model = Pedido::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('cliente_id')
                ->relationship('cliente','apellidos')
                ->searchable()
                ->preload()
                ->createOptionForm([
                    Forms\Components\TextInput::make('nombres')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('apellidos')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('gmail')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('direccion')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('telefono')
                        ->required()
                        ->maxLength(255),
                ])
                ->required(),
                Forms\Components\Select::make('empleado_id')
                ->relationship('empleado','nombres')
                ->searchable()
                ->preload()
                ->createOptionForm([
                     Forms\Components\TextInput::make('nombres')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('apellidos')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('dni')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('telefono')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('gmail')
                        ->required()
                        ->maxLength(255),      
                    Forms\Components\TextInput::make('password')
                        ->required()
                        ->password()
                        ->maxLength(255),      
                ]),
               Forms\Components\Select::make('pago_id')
                    ->relationship(
                        name: 'pago',
                        titleAttribute: 'id',
                        modifyQueryUsing: fn ($query) => $query->orderBy('id', 'desc') // 👈 Aquí ordenas
                    )
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                   FileUpload::make('comprobante')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png']) // Asegura que solo se suban imágenes
                    ->directory('comprobantes') // Carpeta dentro de storage/app/public
                    ->visibility('public'), // Hace que sea accesible públicamente
                    Forms\Components\TextInput::make('totalPagar')
                        ->required()
                        ->numeric()
                        ->step(0.01),
                    Forms\Components\Select::make('estado')
                        ->options([
                            'en proceso' => 'En Proceso',
                            'pagado' => 'Pagado'
                    ])
                        ]),

                        Forms\Components\Select::make('estado')
                            ->options([
                                'pendiente' => 'Pendiente',
                                'pagado' => 'Pagado',
                                'cancelado' => 'Cancelado'
                            ])    

                    ]);
            }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                ->searchable(),
                Tables\Columns\TextColumn::make('cliente.apellidos')
                ->searchable(),
                Tables\Columns\TextColumn::make('empleado.nombres')
                ->searchable(),
                Tables\Columns\TextColumn::make('pago_id')
                ->searchable(),
                Tables\Columns\TextColumn::make('estado')
                ->searchable(),
                Tables\Columns\TextColumn::make('fechaPedido')
                ->searchable(),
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
            'index' => Pages\ListPedidos::route('/'),
            'create' => Pages\CreatePedido::route('/create'),
            'edit' => Pages\EditPedido::route('/{record}/edit'),
        ];
    }
}
