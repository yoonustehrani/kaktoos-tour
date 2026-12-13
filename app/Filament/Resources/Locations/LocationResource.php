<?php

namespace App\Filament\Resources\Locations;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColumnGroup;
use App\Tables\Columns\CoutryImage;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Locations\Pages\ListLocations;
use App\Filament\Resources\Locations\Pages\CreateLocation;
use App\Filament\Resources\Locations\Pages\EditLocation;
use App\Enums\LocationType;
use App\Filament\Forms\Components\PhotoPicker;
use App\Filament\Resources\LocationResource\Pages;
use App\Filament\Resources\LocationResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\City;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LocationResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Places';

    protected static ?string $model = Location::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-map-pin';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('city_id')
                    ->label('شهر')
                    ->searchable()
                    ->preload()
                    ->allowHtml()
                    ->options(fn (): array => get_cities())
                    ->getSearchResultsUsing(fn (string $search): array => get_cities(search: $search))
                    ->getOptionLabelUsing(function ($value): ?string {
                        $location = City::find($value);
                        return $location ? format_location_option($location) : null;
                    })
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function($state, Set $set) {
                        if ($state) {
                            $city = City::find($state);
                            $set('name', $city->name);
                            $set('name_fa', $city->name_fa);
                            $set('country_code', $city->country_code);
                        }
                    }),
                Hidden::make('country_code')->required(),
                TextInput::make('name')->translateLabel()->alpha()->required()->maxLength(100),
                TextInput::make('name_fa')->translateLabel()->alpha()->required()->maxLength(100),
                Select::make('type')->required()->options(LocationType::class)->enum(LocationType::class)->label('نوع لوکیشن'),
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        PhotoPicker::make('gallery')
                        ->label('گالری تصاویر')
                        ->collection('gallery')
                        ->multiple()
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_fa')->translateLabel()->searchable()->sortable(),
                TextColumn::make('name')->translateLabel()->searchable()->sortable(),
                // \App\Tables\Columns\CoutryImage::make('country.code')->translateLabel()->searchable(['name_fa', 'name']),
                TextColumn::make('type')->badge()->label('نوع لوکیشن'),
                ColumnGroup::make('city', [
                    TextColumn::make('city.name')->label('')->searchable(),
                    TextColumn::make('city.name_fa')->label('')->searchable(),
                ])->label('City')->translateLabel(),
                ColumnGroup::make('country', [
                    CoutryImage::make('country_code')->label('')->searchable(),
                    TextColumn::make('country.name_fa')->label('')->searchable(),
                ])->label('Country')->translateLabel()
            ])
            ->filters([
                TernaryFilter::make('is_origin')
                    ->label('Location Type')
                    ->placeholder(__('All'))
                    ->trueLabel(__('Origins'))
                    ->falseLabel(__('Destinations'))
                    ->translateLabel()
                    ->queries(
                        true: fn (Builder $query) => $query->where('is_origin', true),
                        false: fn (Builder $query) => $query->where('is_origin', false),
                        blank: fn (Builder $query) => $query, // In this example, we do not want to filter the query when it is blank.
                    )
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
            'index' => ListLocations::route('/'),
            'create' => CreateLocation::route('/create'),
            'edit' => EditLocation::route('/{record}/edit'),
        ];
    }
}
