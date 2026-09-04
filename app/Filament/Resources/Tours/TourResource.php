<?php

namespace App\Filament\Resources\Tours;

use Filament\Schemas\Schema;
use App\Filament\Resources\Tours\Pages\ListTours;
use App\Filament\Resources\Tours\Pages\CreateTour;
use App\Filament\Resources\Tours\Pages\EditTour;
use App\Filament\Resources\Tours\Pages\ManageTourPackages;
use App\Filament\Resources\Tours\Pages\ViewTour;
use App\Filament\Resources\Tours\RelationManagers\DatesRelationManager;
use App\Filament\Resources\Tours\RelationManagers\PackagesRelationManager;
use App\Filament\Resources\Tours\Tables\ToursTable;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Tour;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Override;

class TourResource extends Resource
{
    use ResourceCommonMethods;

    protected static string | \UnitEnum | null $navigationGroup = 'Tour';

    protected static ?string $model = Tour::class;

    protected static string | \BackedEnum | null $navigationIcon = 'fas-suitcase';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return ToursTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            'dates' => DatesRelationManager::class,
            'packages' => PackagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTours::route('/'),
            'create' => CreateTour::route('/create'),
            'edit' => EditTour::route('/{record}/edit'),
            'view' => ViewTour::route('/{record}'),
        ];
    }
}
