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
use App\Filament\Resources\Locations\LocationResource;
use App\Filament\Resources\TourResource\Pages;
use App\Filament\Resources\TourResource\RelationManagers;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Tour;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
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

    protected static ?int $navigationSort = 1;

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
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('row')
                    ->translateLabel()
                    ->rowIndex(),
                TextColumn::make('title')->searchable()->translateLabel(),
                TextColumn::make('origin.name_fa')->translateLabel(),
                TextColumn::make('destinations')
                    ->formatStateUsing(fn($record) => $record->destinations
                        ->map('format_location_option')
                        // ->map(fn($location) => '<a href="' . LocationResource::getUrl('edit', ['record' => $location->getKey()]) .  '">' . format_location_option($location) . '</a>')
                        ->implode('<span>,</span>')
                    )
                    ->html()
                    ->label('مقصد(ها)'),
                // Tables\Columns\TextColumn::make('destinations.location.name_fa')->translateLabel(),
                TextColumn::make('type')->badge()
                    ->label('Tour type')
                    ->translateLabel(),
                TextColumn::make('created_at')
                    ->jalaliDateTime()
                    ->sortable()
                    ->translateLabel(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(TourType::class)
                    ->multiple()
                    ->label('Tour type')
                    ->translateLabel()
            ], FiltersLayout::AboveContentCollapsible)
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
            'index' => ListTours::route('/'),
            'create' => CreateTour::route('/create'),
            'edit' => EditTour::route('/{record}/edit'),
        ];
    }
}
