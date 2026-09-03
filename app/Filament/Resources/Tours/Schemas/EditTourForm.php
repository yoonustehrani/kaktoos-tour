<?php

namespace App\Filament\Resources\Tours\Schemas;

use App\Enums\LocationType;
use App\Enums\RoomServiceType;
use App\Enums\TourDateStatus;
use App\Enums\TourPaymentType;
use App\Enums\TourStatus;
use App\Enums\TourTravelType;
use App\Enums\TourType;
use App\Filament\Forms\Components\PhotoPicker;
use App\Filament\Resources\Hotels\HotelResource;
use App\Models\Airline;
use App\Models\Hotel;
use App\Models\Location;
use App\Models\Package;
use App\Models\Tour;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;

class EditTourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(6)
            ->components([
                Grid::make(1)
                    ->schema([
                        self::SectionOne(),
                        Section::make()
                            ->schema([
                                PhotoPicker::make('gallery')
                                    ->label('گالری تصاویر')
                                    ->collection('gallery')
                                    ->multiple(),
                            ])
                    ])->columnSpan(4),
                Grid::make(1)
                    ->schema([
                        self::SectionImage(),
                        Section::make('وضعیت')
                            ->schema([
                                Select::make('status')
                                    ->label('وضعیت انتشار')
                                    ->options(TourStatus::class),
                            ])
                    ])->columnSpan(2),
                // Wizard::make([
                //     self::StepOne(),
                //     self::StepImage(),
                //     // self::StepLocations(),
                //     // self::stepAirlines(),
                //     // self::stepDates(),
                //     // self::stepPackages()
                // ])->columnSpanFull()
                // ->columnSpan(4),
            ]);
    }

    protected static function SectionOne(): Section
    {
        return Section::make('')
            ->columns(3)
            ->schema([
                Select::make('type')
                    ->label('نوع تور')
                    // ->options(TourType::class)
                    ->options(
                        collect(TourType::cases())->mapWithKeys(fn($item) => [$item->value => sprintf(
                                '<div class="flex items-center gap-2 p-1">%s <span>%s</span></div>',
                                svg($item->getIcon(), 'w-5 h-5 text-gray-500')->toHtml(),
                                $item->getLabel()
                            )])->toArray()
                    )
                    ->enum(TourType::class)
                    ->allowHtml()
                    ->required()
                    ->afterStateUpdated(function(?TourType $state, Set $set) {
                        if ($state === TourType::ONEDAY) {
                            $set('number_of_nights', 0);
                        }
                    })
                    ->reactive(),
                TextInput::make('title')
                    ->label('عنوان تور')
                    ->required(),
                TextInput::make('number_of_nights')
                    ->label('شب های اقامت')
                    ->numeric()
                    ->disabled(fn(Get $get) => $get('type') === TourType::ONEDAY)
                    ->default(0)
                    ->minValue(fn(Get $get) => $get('type') === TourType::ONEDAY ? 0 : 1)
                    ->required(),
                Select::make('travel_type')
                    ->label('نوع سفر')
                    ->options(TourTravelType::class)
                    ->required()
                    ->reactive(),
                self::AirlinesField()
            ]);
    }

    protected static function StepLocations(): Step
    {
        return Step::make('مبدا و مقصد')
            ->columns(2)
            ->schema([
                Select::make('origin_id')
                    ->label('مبدا')
                    ->searchable()
                    ->preload()
                    ->allowHtml()
                    ->options(fn (): array => get_locations(destination: false))
                    ->getSearchResultsUsing(fn (string $search): array => get_locations(destination: false, search: $search))
                    ->getOptionLabelUsing(function ($value): ?string {
                        $location = Location::find($value);

                        return $location ? format_location_option($location) : null;
                    })
                    ->required(),

                Repeater::make('destinations')
                    ->label('مقصد ها')
                    ->relationship('destinations')
                    ->orderColumn('order')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                       Select::make('location_id')
                            ->label('مقصد')
                            ->searchable()
                            ->preload()
                            ->allowHtml()
                            ->options(fn (): array => get_locations(destination: true))
                            ->getSearchResultsUsing(fn (string $search): array => get_locations(destination: true, search: $search))
                            ->getOptionLabelUsing(function ($value): ?string {
                                $location = Location::with('country')->find($value);

                                return $location ? format_location_option($location) : null;
                            })
                            ->required(),

                        TextInput::make('number_of_nights')
                            ->label('تعداد شب اقامت')
                            ->numeric()
                            ->minValue(0)
                            ->required(),

                        Toggle::make('requires_visa')
                            ->label('نیاز به ویزا')
                            ->live()
                            ->default(false),

                        TextInput::make('visa_preparation_days')
                            ->label('زمان آماده سازی ویزا (روز)')
                            ->numeric()
                            ->minValue(1)
                            ->visible(fn (Get $get): bool => (bool) $get('requires_visa'))
                            ->required(fn (Get $get): bool => (bool) $get('requires_visa')),
                    ])->saveRelationshipsUsing(function(Tour $record, $state) {
                        $destinations = collect($state)->mapWithKeys(fn($item) => [
                            $item['location_id'] => Arr::except($item, ['location_id'])
                        ])->toArray();
                        $i = 0;
                        foreach ($destinations as &$destination) {
                            $destination['order'] = $i;
                            $i++;
                        }
                        $record->destinations()->sync($destinations);
                    })
            ]);
    }

    protected static function SectionImage(): Section
    {
        return Section::make()
            ->schema([
                PhotoPicker::make('cover_image')
                    ->label('تصویر شاخص')
                    ->collection('cover_image'),
            ]);
    }

    protected static function AirlinesField(): Select
    {
        $formatAirline = function(Airline $record) {
            $logo = '';
            if ($record->logo?->file) {
                $logo = "<img class='h-8 w-auto' src='{$record->logo->file->thumbnail_url}'/>";
            }
            $secondName = $record->name_fa ? $record->name_fa . ' - ' : '';
            return sprintf(<<<HTML
                <div class="flex items-center gap-3">{$logo}<span>%s{$record->name}</span></div>
            HTML, $secondName);
        };

        return Select::make('airlines')
            ->label('ایرلاین ها')
            ->relationship('airlines', 'name', fn($query) => $query->with('logo'))
            ->multiple()
            ->searchable(['name_fa', 'name'])
            ->optionsLimit(5)
            ->preload()
            ->getOptionLabelFromRecordUsing($formatAirline)
            ->allowHtml()
            ->columnSpanFull();
            // ->visible(fn(Get $get) => $get('travel_type') === TourTravelType::FLIGHT);
    }

    // protected static function stepDates(): Step
    // {
    //     return Step::make('تاریخ های برگزاری')
    //         ->schema([
    //             Repeater::make('dates')
    //                 ->relationship('dates')
    //                 ->label('تاریخ ها')
    //                 ->columns(3)
    //                 ->schema([
    //                     DatePicker::make('start_date')
    //                         ->label('تاریخ شروع')
    //                         ->jalali()
    //                         ->required(),
    //                     DatePicker::make('end_date')
    //                         ->label('تاریخ پایان')
    //                         ->jalali()
    //                         ->after('start_date')
    //                         ->required(),
    //                     TextInput::make('capacity')
    //                         ->label('ظرفیت')
    //                         ->numeric()
    //                 ])->mutateRelationshipDataBeforeCreateUsing(function($state) {
    //                     $state['status'] = TourDateStatus::ACTIVE;
    //                 })
    //         ]);
    // }

    protected static function saveButton()
    {
        return Flex::make([])
            ->columnSpanFull()
            ->alignCenter()
            ->schema([
                Actions::make([
                    Action::make('save')
                        ->label('ذخیره')
                        ->action('save')
                ])
            ]);
    }
}
