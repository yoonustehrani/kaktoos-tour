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
use App\Filament\Resources\Tours\Pages\ManageTourPackages;
use App\Filament\Resources\Tours\Pages\ViewTour;
use App\Filament\Resources\Tours\RelationManagers\PackagesRelationManager;
use App\Filament\Resources\Tours\Tables\ToursTable;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\Location;
use App\Models\Tour;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\Select;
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
        return ToursTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // 'packages' => PackagesRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTours::route('/'),
            'create' => CreateTour::route('/create'),
            'edit' => EditTour::route('/{record}/edit'),
            'view' => ViewTour::route('/{record}'),
            'packages' => ManageTourPackages::route('/{record}/packages')
        ];
    }
}
