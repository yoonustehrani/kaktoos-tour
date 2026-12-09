<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Schemas;

use App\Enums\Currency;
use App\Enums\RoomType;
use App\Enums\TransportationType;
use App\Filament\Resources\Tours\Resources\Packages\PackageResource;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\City;
use App\Models\Location;
use App\Models\Package;
use App\Models\Tour;
use App\Models\TourDate;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Support\RawJs;

class TourDateForm
{
    public static function configure(Schema $schema, Tour $tour): Schema
    {
        $tour->load('packages.hotels');
        return $schema
            ->components([
                Section::make([
                    DatePicker::make('start_date')
                        ->translateLabel()
                        ->jalali()
                        ->required(),
                    DatePicker::make('end_date')
                        ->translateLabel()
                        ->jalali()
                        ->required(),
                    TextInput::make('capacity')
                        ->translateLabel()
                        ->numeric()
                        ->default(null),
                    Toggle::make('is_active')
                        ->label('فعال')
                        ->required(),
                    // Textarea::make('meta')
                    //     ->required()
                    //     ->default('null')
                    //     ->columnSpanFull(),
                ])->columns(3),
                Section::make('مسیر سفر')
                    ->headerActions([
                        fn(Get $get, Set $set) => Action::make('copy-from-date')
                            ->label('کپی از تاریخ دیگر')
                            ->modal()
                            ->schema([
                                Select::make('target_date')
                                    ->required()
                                    ->label('از کدام تاریخ کپی شود؟')
                                    ->options(function ($livewire) {
                                        $tour = $livewire->getParentRecord();
                                        return $tour->dates()->pluck('start_date', 'id')->map(fn($x) => jalali($x)->format('Y/m/d'));
                                    })
                            ])
                            ->modalHeading('کپی کردن مسیر سفر از تاریخ دیگر این تور')
                            ->action(function($data, $livewire) use ($set) {
                                $date = TourDate::findOrFail($data['target_date']);
                                if (!isset($date->meta['journeys'])) {
                                    Notification::make()
                                        ->danger()
                                        ->body('اطلاعات مسیر سفر یافت نشد.')
                                        ->send();
                                    return;
                                }
                                
                                // $journeysWithKeys = collect($date->meta['journeys'])
                                //     ->mapWithKeys(fn ($item) => [(string) \Str::uuid() => $item])
                                //     ->toArray();

                                // $set('meta.journeys', $journeysWithKeys);
                                $set('meta.journeys', $date->meta['journeys']);
                            })
                    ])
                    ->schema([
                        Repeater::make('meta.journeys')
                            ->label('مسیرهای سفر')
                            ->hiddenLabel()
                            ->orderColumn('order')
                            ->schema([
                                Select::make('origin_location')
                                    ->label('از شهر')
                                    ->searchable()
                                    ->preload()
                                    ->allowHtml()
                                    ->options(fn (): array => get_cities())
                                    ->getSearchResultsUsing(fn (string $search): array => get_cities(search: $search))
                                    ->getOptionLabelUsing(function ($value): ?string {
                                        $location = City::find($value);
                                        return $location ? format_location_option($location) : null;
                                    })
                                    ->required(),
                                Select::make('destination_location')
                                    ->label('به شهر')
                                    ->searchable()
                                    ->preload()
                                    ->allowHtml()
                                    ->options(fn (): array => get_cities())
                                    ->getSearchResultsUsing(fn (string $search): array => get_cities(search: $search))
                                    ->getOptionLabelUsing(function ($value): ?string {
                                        $location = City::find($value);
                                        return $location ? format_location_option($location) : null;
                                    })
                                    ->required(),
                                Select::make('transportation_type')
                                    ->label('وسیله حمل و نقل')
                                    ->options(get_enum_icon_options(TransportationType::cases()))
                                    ->enum(TransportationType::class)
                                    ->allowHtml(),
                                TextInput::make('departure_time')
                                    ->prefixIcon(Heroicon::Clock)
                                    ->label('ساعت پرواز')
                                    ->mask('99:99')
                                    ->regex('/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/')
                                    ->validationMessages([
                                        'regex' => 'فرمت ساعت باید ۲۴ ساعته باشد (مثال: ۱۸:۳۰)',
                                    ]),

                                TextInput::make('duration')
                                    ->prefixIcon(Heroicon::Clock)
                                    ->label('مدت پرواز')
                                    ->mask('99:99')
                                    ->regex('/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/')
                                    ->validationMessages([
                                        'regex' => 'فرمت زمان باید معتبر باشد (مثال: ۰۲:۰۰)',
                                    ]),
                                TextInput::make('baggage')
                                    ->label('بار مجاز')
                                    ->numeric()
                                    ->prefix('کیلوگرم')
                                    ->extraAttributes([
                                        'dir' => 'ltr'
                                    ]),
                                Select::make('transportation_firm')
                                    ->label('ایرلاین')
                                    ->searchable()
                                    ->preload()
                                    ->allowHtml()
                                    ->options(fn (): array => get_airlines())
                                    ->getSearchResultsUsing(fn (string $search): array => get_airlines(search: $search))
                                    ->getOptionLabelUsing(function ($value): ?string {
                                        $location = Airline::find($value);

                                        return $location ? format_airline_option($location) : null;
                                    }),
                                Grid::make(2)
                                    ->columnSpanFull()
                                    ->schema([
                                        Select::make('departure')
                                            ->label('از فرودگاه')
                                            ->prefixIcon('fas-plane-departure')
                                            ->searchable()
                                            ->preload()
                                            ->allowHtml()
                                            ->options(fn (): array => get_airports())
                                            ->getSearchResultsUsing(fn (string $search): array => get_airports(search: $search))
                                            ->getOptionLabelUsing(function ($value): ?string {
                                                $location = Airport::find($value);

                                                return $location ? format_airport_option($location) : null;
                                            }),
                                        Select::make('arrival')
                                            ->label('به فرودگاه')
                                            ->prefixIcon('fas-plane-arrival')
                                            ->searchable()
                                            ->preload()
                                            ->allowHtml()
                                            ->options(fn (): array => get_airports())
                                            ->getSearchResultsUsing(fn (string $search): array => get_airports(search: $search))
                                            ->getOptionLabelUsing(function ($value): ?string {
                                                $location = Airport::find($value);

                                                return $location ? format_airport_option($location) : null;
                                            })
                                    ])
                                ])->columns(3),
                    ])
            ])->columns(1);
    }
}
