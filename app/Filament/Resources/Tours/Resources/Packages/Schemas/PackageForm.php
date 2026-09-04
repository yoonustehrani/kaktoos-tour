<?php

namespace App\Filament\Resources\Tours\Resources\Packages\Schemas;

use App\Enums\RoomServiceType;
use App\Models\Hotel;
use App\Models\Package;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

class PackageForm
{
    public static function configure(Schema $schema): Schema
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

        return $schema
            ->components([
                TextInput::make('title')
                    ->default(null)
                    ->translateLabel(),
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
                            // ->createOptionForm(fn($schema) => HotelResource::form($schema))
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
            ]);
    }
}
