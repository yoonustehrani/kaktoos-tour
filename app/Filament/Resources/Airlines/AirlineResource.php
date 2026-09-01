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

    protected static ?int $navigationSort = 2;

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
            ->query(fn() => Airline::query()->with('logo.file', 'country'))
            ->searchable(['name', 'name_fa', 'iata_code', 'icao_code'])
            ->columns([
                // Tables\Columns\ImageColumn::make('logo')->width('auto')->height(30)->translateLabel(),
                TextColumn::make('label')
                    ->html()
                    ->formatStateUsing(function(Airline $record) {
                        $logo = '';
                        if ($record->logo?->file) {
                            $logo = "<img class='h-8 w-auto' src='{$record->logo->file->thumbnail_url}'/>";
                        }
                        $secondName = $record->name_fa ? $record->name_fa . ' - ' : '';
                        return sprintf(<<<HTML
                            <div class="flex gap-3">{$logo}<span>%s{$record->name}</span></div>
                        HTML, $secondName);
                    })
                    ->translateLabel(),
                // TextColumn::make('name_fa')->searchable()->translateLabel(),
                TextColumn::make('iata_code')->label('IATA')->translateLabel(),
                TextColumn::make('icao_code')->label('ICAO')->translateLabel(),
                TextColumn::make('country.name_fa')
                    ->html()
                    ->formatStateUsing(function(Airline $record) {
                        $image = "<img class='h-8 w-auto' src='" . asset('images/flags/1x1/' . strtolower($record->country_code) . '.svg' ) . "'/>";
                        $secondName = $record->country->name_fa ? $record->country->name_fa . ' - ' : '';
                        return sprintf(<<<HTML
                            <div class="flex gap-3">{$image}<span>%s{$record->country->name}</span></div>
                        HTML, $secondName);
                    })
                    ->searchable()
                    ->label('کشور'),
                // ColumnGroup::make('country', [
                //     CoutryImage::make('country_code')->label(''),
                //     TextColumn::make('country.name_fa')->label(''),
                // ])->label('Country')->translateLabel()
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
