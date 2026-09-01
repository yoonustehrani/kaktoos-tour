<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AirportResource\Pages;
use App\Filament\Resources\AirportResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Airport;
use App\Tables\Columns\CoutryImage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AirportResource extends Resource
{
    use ResourceCommonMethods;

    protected static ?string $navigationGroup = 'Places';

    protected static ?string $model = Airport::class;

    protected static ?string $navigationIcon = 'fas-plane';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('iata_code')->searchable()->label('IATA')->translateLabel(),
                Tables\Columns\TextColumn::make('name')->searchable()->translateLabel(),
                Tables\Columns\TextColumn::make('name_fa')->searchable()->translateLabel(),
                Tables\Columns\IconColumn::make('is_international')->boolean()->translateLabel(),
                Tables\Columns\ColumnGroup::make('city', [
                    Tables\Columns\TextColumn::make('city.name')->searchable()->label(''),
                    Tables\Columns\TextColumn::make('city.name_fa')->searchable()->label(''),
                ])->label('City')->translateLabel(),
                Tables\Columns\ColumnGroup::make('country', [
                    CoutryImage::make('country_code')->label(''),
                    Tables\Columns\TextColumn::make('country.name_fa')->label(''),
                ])->label('Country')->translateLabel()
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
            'index' => Pages\ListAirports::route('/'),
            'create' => Pages\CreateAirport::route('/create'),
            'edit' => Pages\EditAirport::route('/{record}/edit'),
        ];
    }
}
