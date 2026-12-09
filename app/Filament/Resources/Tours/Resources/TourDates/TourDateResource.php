<?php

namespace App\Filament\Resources\Tours\Resources\TourDates;

use App\Filament\Resources\Tours\Resources\TourDates\Pages\CreateTourDate;
use App\Filament\Resources\Tours\Resources\TourDates\Pages\EditTourDate;
use App\Filament\Resources\Tours\Resources\TourDates\Pages\TourDatePricing;
use App\Filament\Resources\Tours\Resources\TourDates\Pages\ViewTourDate;
use App\Filament\Resources\Tours\Resources\TourDates\Schemas\TourDateForm;
use App\Filament\Resources\Tours\Resources\TourDates\Schemas\TourDateInfolist;
use App\Filament\Resources\Tours\Resources\TourDates\Tables\TourDatesTable;
use App\Filament\Resources\Tours\TourResource;
use App\Filament\Traits\ResourceCommonMethods;
use App\Models\TourDate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class TourDateResource extends Resource
{
    use ResourceCommonMethods;

    protected static ?string $model = TourDate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = TourResource::class;

    protected static ?string $recordTitleAttribute = 'start_date';

    // public static function form(Schema $schema): Schema
    // {
    //     return TourDateForm::configure($schema);
    // }

    public static function infolist(Schema $schema): Schema
    {
        return TourDateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TourDatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    #[Override]
    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return jalali($record->start_date)->format('Y/m/d');
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateTourDate::route('/create'),
            'pricing' => TourDatePricing::route('/{record}/pricing'),
            'edit' => EditTourDate::route('/{record}/edit'),
            'view' => ViewTourDate::route('/{record}'),
        ];
    }
}
