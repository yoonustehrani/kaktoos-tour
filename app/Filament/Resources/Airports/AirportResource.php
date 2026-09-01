<?php

namespace App\Filament\Resources\Airports;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Airports\Pages\ListAirports;
use App\Filament\Resources\Airports\Pages\CreateAirport;
use App\Filament\Resources\Airports\Pages\EditAirport;
use App\Filament\Resources\AirportResource\Pages;
use App\Filament\Resources\AirportResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Airport;
use App\Tables\Columns\CoutryImage;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AirportResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Places';

    protected static ?string $model = Airport::class;

    protected static string | \BackedEnum | null $navigationIcon = 'fas-plane';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('iata_code')->searchable()->label('IATA')->translateLabel(),
                TextColumn::make('name')->searchable()->translateLabel(),
                TextColumn::make('name_fa')->searchable()->translateLabel(),
                IconColumn::make('is_international')->boolean()->translateLabel(),
                ColumnGroup::make('city', [
                    TextColumn::make('city.name')->searchable()->label(''),
                    TextColumn::make('city.name_fa')->searchable()->label(''),
                ])->label('City')->translateLabel(),
                ColumnGroup::make('country', [
                    CoutryImage::make('country_code')->label(''),
                    TextColumn::make('country.name_fa')->label(''),
                ])->label('Country')->translateLabel()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListAirports::route('/'),
            'create' => CreateAirport::route('/create'),
            'edit' => EditAirport::route('/{record}/edit'),
        ];
    }
}
