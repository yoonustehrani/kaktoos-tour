<?php

namespace App\Filament\Resources\Countries;

use App\Filament\Forms\Components\PhotoPicker;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use App\Tables\Columns\CoutryImage;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Countries\Pages\ListCountries;
use App\Filament\Resources\Countries\Pages\CreateCountry;
use App\Filament\Resources\Countries\Pages\EditCountry;
use App\Filament\Resources\CountryResource\Pages;
use App\Filament\Resources\CountryResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Country;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountryResource extends Resource
{
    use ResourceCommonMethods; 

    protected static string | \UnitEnum | null $navigationGroup = 'Places';

    protected static ?string $model = Country::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-flag';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('code')->translateLabel()->alpha()->required()->length(2),
                        TextInput::make('name')->translateLabel()->alpha()->required()->maxLength(100),
                        TextInput::make('name_fa')->translateLabel()->alpha()->required()->maxLength(100),
                    ])->columns(3),
                Section::make()
                    ->schema([
                        PhotoPicker::make('gallery')
                        ->label('گالری تصاویر')
                        ->collection('gallery')
                        ->multiple()
                    ])
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_fa')->translateLabel()->searchable(),
                TextColumn::make('name')->translateLabel()->searchable(),
                CoutryImage::make('code')->label('')->translateLabel()->searchable(),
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
            'index' => ListCountries::route('/'),
            'create' => CreateCountry::route('/create'),
            'edit' => EditCountry::route('/{record}/edit'),
        ];
    }

    // public static function getNavigationGroup(): ?string
    // {
    //     return __('Places');
    // } 
}
