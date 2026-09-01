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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;

class CreateTourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(6)
            ->components([
                Wizard::make([
                    self::StepOne(),
                    self::StepImage(),
                    self::StepLocations(),
                    self::stepAirlines(),
                    self::stepDates(),
                    self::stepPackages()
                ])->columnSpanFull()
                // ->columnSpan(4),
                // Grid::make(1)
                //     ->schema([

                //     ])
                //     ->columnSpan(2)
                // TextInput::make('slug')
                //     ->required(),
                // TextInput::make('origin_id')
                //     ->required()
                //     ->numeric(),
                // Select::make('status')
                //     ->options(TourStatus::class)
                //     ->required(),
                // TextInput::make('airline_id')
                //     ->required()
                //     ->numeric(),
                // TextInput::make('meta')
                //     ->required()
                //     ->default('null'),
                // FileUpload::make('image_id')
                //     ->image()
                //     ->required(),
            ]);
    }

    protected static function StepOne(): Step
    {
        return Step::make('تور جدید')
            ->columns(3)
            ->schema([
                Select::make('type')
                    ->label('نوع تور')
                    ->options(TourType::class)
                    // ->options(
                    //     collect(TourType::cases())->mapWithKeys(fn($item) => [$item->value => sprintf(
                    //             '<div class="flex items-center gap-2">%s <span>%s</span></div>',
                    //             svg($item->getIcon(), 'w-5 h-5 text-gray-500')->toHtml(),
                    //             $item->getLabel()
                    //         )])->toArray()
                    // )
                    // ->enum(TourType::class)
                    // ->allowHtml()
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
                    ->required(),
            ]);
    }

    protected static function StepLocations(): Step
    {
        $getLocations = function (bool $destination, ?string $search = null): array {
            $query =  Location::query();
            if ($destination) {
                $query->notOrigin();
            } else {
                $query->origin();
            }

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

        return Step::make('مبدا و مقصد')
            ->columns(2)
            ->schema([
                Select::make('origin_id')
                    ->label('مبدا')
                    ->searchable()
                    ->preload()
                    ->allowHtml()
                    ->options(fn (): array => $getLocations(destination: false))
                    ->getSearchResultsUsing(fn (string $search): array => $getLocations(destination: false, search: $search))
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
                            ->options(fn (): array => $getLocations(destination: true))
                            ->getSearchResultsUsing(fn (string $search): array => $getLocations(destination: true, search: $search))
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

    protected static function StepImage(): Step
    {
        return Step::make('تصویر تور')
            ->schema([
                PhotoPicker::make('cover_image')
                    ->label('تصویر شاخص')
                    ->collection('cover_image'),
                // PhotoPicker::make('gallery')
                //     ->label('گالری تصاویر')
                //     ->collection('gallery')
                //     ->multiple(),
                // Select::make('payment_type')
                //     ->label('روش پرداختی')
                //     ->options(TourPaymentType::class)
                //     ->required(),
            ]);
    }

    protected static function stepAirlines(): Step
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

        return Step::make('ایرلاین ها')
            ->visible(fn(Get $get) => $get('travel_type') === TourTravelType::FLIGHT)
            ->columns(2)
            ->schema([
                Select::make('airlines')
                    ->label('ایرلاین ها')
                    ->relationship('airlines', 'name', fn($query) => $query->with('logo'))
                    ->multiple()
                    ->searchable(['name_fa', 'name'])
                    ->optionsLimit(5)
                    ->preload()
                    ->getOptionLabelFromRecordUsing($formatAirline)
                    ->allowHtml()
                    ->columnSpanFull()
            ]);
    }

    protected static function stepDates(): Step
    {
        return Step::make('تاریخ های برگزاری')
            ->schema([
                Repeater::make('dates')
                    ->relationship('dates')
                    ->label('تاریخ ها')
                    ->columns(3)
                    ->schema([
                        DatePicker::make('start_date')
                            ->label('تاریخ شروع')
                            ->jalali()
                            ->required(),
                        DatePicker::make('end_date')
                            ->label('تاریخ پایان')
                            ->jalali()
                            ->after('start_date')
                            ->required(),
                        TextInput::make('capacity')
                            ->label('ظرفیت')
                            ->numeric()
                    ])->mutateRelationshipDataBeforeCreateUsing(function($state) {
                        $state['status'] = TourDateStatus::ACTIVE;
                    })
            ]);
    }

    protected static function stepPackages(): Step
    {   
        $getHotels = function (?string $search = null): array {
            return Hotel::query()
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
                ->mapWithKeys(fn (Hotel $hotel) => [
                    $hotel->id => format_hotel_option($hotel),
                ])
                ->toArray();
        };

        return Step::make('پکیج ها')
            ->columns(2)
            ->schema([
                Select::make('payment_type')
                    ->label('شیوه پرداخت')
                    ->options(TourPaymentType::class)
                    ->required(),
                Repeater::make('packages')
                    ->relationship('packages')
                    ->label('پکیج ها')
                    ->orderColumn('order')
                    ->columns(3)
                    ->schema([
                        TextInput::make('title')
                            ->label('عنوان پکیج'),
                        Repeater::make('hotels')
                            ->relationship('hotels')
                            ->label('هتل ها')
                            ->schema([
                                Select::make('hotel_id')
                                    ->relationship('hotel')
                                    ->label('هتل')
                                    ->searchable()
                                    ->preload()
                                    ->allowHtml()
                                    ->options(fn (): array => $getHotels())
                                    ->getSearchResultsUsing(fn (string $search): array => $getHotels(search: $search))
                                    ->getOptionLabelUsing(function ($value): ?string {
                                        $hotel = Hotel::find($value);
                                        return $hotel ? format_hotel_option($hotel) : null;
                                    })
                                    ->createOptionForm(fn($schema) => HotelResource::form($schema))
                                    ->required(),
                                TextInput::make('number_of_nights')
                                    ->label('شب های اقامت')
                                    ->numeric()
                                    ->required(),
                                Select::make('room_service_type')
                                    ->label('سرویس اتاق')
                                    ->options(RoomServiceType::class)
                                    ->required()
                            ])
                            ->saveRelationshipsUsing(function(Package $record, $state) {
                                $record->hotels()->sync(
                                    collect($state)->mapWithKeys(fn($item) => [
                                        $item['hotel_id'] => Arr::except($item, 'hotel_id')
                                    ])->toArray()
                                );
                            })
                            ->columns(3)
                            ->columnSpanFull()
                    ])->columnSpanFull()
            ]);
    }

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
