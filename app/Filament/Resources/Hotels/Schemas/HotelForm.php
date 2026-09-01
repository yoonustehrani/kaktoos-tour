<?php

namespace App\Filament\Resources\Hotels\Schemas;

use App\Enums\HotelGrade;
use App\Filament\Forms\Components\PhotoPicker;
use App\Models\Location;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class HotelForm
{
    public static function configure(Schema $schema): Schema
    {
        $getLocations = function (?string $search = null): array {
            $query =  Location::query();

            return $query
                ->when(
                    $search,
                    fn ($query) => $query->where(function ($q) use ($search) {
                        $q->where('name', 'ilike', "%{$search}%")
                            ->orWhere('name_fa', 'ilike', "%{$search}%")
                            ->orWhereHas(
                                'country', fn ($cq) => $cq->where('name', 'ilike', "%{$search}%")->orWhere('name_fa', 'ilike', "%{$search}%")
                            );
                    })
                )
                ->limit(5)
                ->get()
                ->mapWithKeys(fn (Location $location) => [
                    $location->id => format_location_option($location),
                ])
                ->toArray();
        };

        return $schema
            ->components([
                Section::make([
                    Select::make('location_id')
                        ->label('شهر')
                        ->searchable()
                        ->preload()
                        ->allowHtml()
                        ->options(fn (): array => $getLocations())
                        ->getSearchResultsUsing(fn (string $search): array => $getLocations(search: $search))
                        ->getOptionLabelUsing(function ($value): ?string {
                            $location = Location::find($value);

                            return $location ? format_location_option($location) : null;
                        })
                        ->required(),
                    TextInput::make('name')
                        ->label('نام لاتین')
                        ->extraAttributes([
                            'dir' => 'ltr'
                        ])
                        ->required(),
                    TextInput::make('name_fa')
                        ->translateLabel()
                        ->required(),
                    Select::make('grade')
                        ->label('درجه بندی هتل')
                        ->options(HotelGrade::class)
                        ->required()
                ])->columnSpan(4)->columns(2),
                Section::make([
                    PhotoPicker::make('cover_image')
                        ->collection('cover_image')
                        ->label('تصویر شاخص')
                        ->required()
                        ->columnSpanFull(),
                ])->columnSpan(2)->columns(1)
            ])->columns(6);
    }
}
