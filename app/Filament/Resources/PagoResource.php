<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PagoResource\Pages;
use App\Filament\Resources\PagoResource\RelationManagers;
use App\Models\Pago;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;
class PagoResource extends Resource
{
    protected static ?string $model = Pago::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               FileUpload::make('comprobante')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png']) // Asegura que solo se suban imágenes
                    ->directory('comprobantes') // Carpeta dentro de storage/app/public
                    ->visibility('public') // Hace que sea accesible públicamente
                    ->required(),
                Forms\Components\TextInput::make('totalPagar')
                    ->required()
                    ->numeric()
                    ->step(0.01),
                Forms\Components\Select::make('estado')
                    ->options([
                        'en proceso' => 'En Proceso',
                        'pagado' => 'Pagado'
                    ])                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                ->searchable(),
               Tables\Columns\ImageColumn::make('comprobante')
                ->url(fn ($record) => Storage::url($record->comprobante))
                ->openUrlInNewTab()
                ->circular(),
                Tables\Columns\TextColumn::make('totalPagar')
                ->searchable(),
                Tables\Columns\TextColumn::make('estado')
                ->searchable(),
                Tables\Columns\TextColumn::make('fechaPago')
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
            'index' => Pages\ListPagos::route('/'),
            'create' => Pages\CreatePago::route('/create'),
            'edit' => Pages\EditPago::route('/{record}/edit'),
        ];
    }
}
