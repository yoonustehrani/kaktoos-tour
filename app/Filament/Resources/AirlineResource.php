<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AirlineResource\Pages;
use App\Filament\Resources\AirlineResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Airline;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AirlineResource extends Resource
{
    use ResourceCommonMethods;

    protected static ?string $navigationGroup = 'Tour';

    protected static ?string $model = Airline::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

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
                Tables\Columns\TextColumn::make('icao_code')->searchable()->label('ICAO')->translateLabel(),
                // Tables\Columns\ImageColumn::make('logo')->width('auto')->height(30)->translateLabel(),
                Tables\Columns\TextColumn::make('name')->searchable()->translateLabel(),
                Tables\Columns\TextColumn::make('name_fa')->searchable()->translateLabel(),
                Tables\Columns\ColumnGroup::make('country', [
                    \App\Tables\Columns\CoutryImage::make('country_code')->label('')->searchable(),
                    Tables\Columns\TextColumn::make('country.name_fa')->label('')->searchable(),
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
            'index' => Pages\ListAirlines::route('/'),
            'create' => Pages\CreateAirline::route('/create'),
            'edit' => Pages\EditAirline::route('/{record}/edit'),
        ];
    }
}
