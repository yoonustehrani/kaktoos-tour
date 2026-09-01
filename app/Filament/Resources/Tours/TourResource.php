<?php

namespace App\Filament\Resources\Tours;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\Tours\Pages\ListTours;
use App\Filament\Resources\Tours\Pages\CreateTour;
use App\Filament\Resources\Tours\Pages\EditTour;
use App\Enums\TourType;
use App\Filament\Resources\TourResource\Pages;
use App\Filament\Resources\TourResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Tour;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Override;

class TourResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Tour';

    protected static ?string $model = Tour::class;

    protected static string | \BackedEnum | null $navigationIcon = 'fas-suitcase';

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
                ImageColumn::make('image_src')->label('Unique Image')->translateLabel()->checkFileExistence(false),
                TextColumn::make('title')->searchable()->translateLabel(),
                TextColumn::make('origin.name_fa')->translateLabel(),
                // Tables\Columns\TextColumn::make('destinations.location.name_fa')->translateLabel(),
                TextColumn::make('type')->badge()
                    ->label('Tour type')
                    ->translateLabel()
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(TourType::class)
                    ->multiple()
                    ->label('Tour type')
                    ->translateLabel()
                    // ->queries(
                    //     true: fn (Builder $query) => $query->where('is_inbound', true),
                    //     false: fn (Builder $query) => $query->where('is_inbound', false),
                    //     blank: fn (Builder $query) => $query, // In this example, we do not want to filter the query when it is blank.
                    // )
            ])
            ->recordActions([
                Action::make('edit')->translateLabel()->url(function(Model $record) {
                    return route('tours.edit', ['tour' => $record->id]);
                })->icon('heroicon-m-pencil-square')
                // Tables\Actions\EditAction::make(),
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
            'index' => ListTours::route('/'),
            'create' => CreateTour::route('/create'),
            'edit' => EditTour::route('/{record}/edit'),
        ];
    }


    #[Override]
    public static function getUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null): string
    {
        if ($name == 'create') {
            return route('tours.create');
        }
        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant);
    }
}
