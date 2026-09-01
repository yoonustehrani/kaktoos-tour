<?php

namespace App\Filament\Resources\Airlines;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColumnGroup;
use App\Tables\Columns\CoutryImage;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Airlines\Pages\ListAirlines;
use App\Filament\Resources\Airlines\Pages\CreateAirline;
use App\Filament\Resources\Airlines\Pages\EditAirline;
use App\Filament\Resources\AirlineResource\Pages;
use App\Filament\Resources\AirlineResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Airline;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AirlineResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Tour';

    protected static ?string $model = Airline::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-building-office-2';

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
                TextColumn::make('icao_code')->searchable()->label('ICAO')->translateLabel(),
                // Tables\Columns\ImageColumn::make('logo')->width('auto')->height(30)->translateLabel(),
                TextColumn::make('name')->searchable()->translateLabel(),
                TextColumn::make('name_fa')->searchable()->translateLabel(),
                ColumnGroup::make('country', [
                    CoutryImage::make('country_code')->label('')->searchable(),
                    TextColumn::make('country.name_fa')->label('')->searchable(),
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
            'index' => ListAirlines::route('/'),
            'create' => CreateAirline::route('/create'),
            'edit' => EditAirline::route('/{record}/edit'),
        ];
    }
}
