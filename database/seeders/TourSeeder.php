<?php

namespace Database\Seeders;

use App\Enums\RoomServiceType;
use App\Enums\RoomType;
use App\Enums\TourType;
use App\Models\Airline;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\Pricing;
use App\Models\Tour;
use App\Models\TourDate;
use App\Models\TravelAgency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            DB::beginTransaction();
            $tour = new Tour();
            $tourFactory = Tour::factory()->withType(TourType::OUTBOUND)->make();
            $tour->fill($tourFactory->except(['destination', 'origin_id']));
            $tour->origin()->associate($tourFactory->origin_id);
            $tour->travel_agency()->associate(TravelAgency::inRandomOrder()->firstOrFail());
            $airline = Airline::whereCountryCode('IR')->inRandomOrder()->firstOrFail();
            $tour->return_airline()->associate($airline);
            $tour->departure_airline()->associate($airline);
            $tour->save();
            $tour->destinations()->attach($tourFactory->destination, [
                'order' => 1,
                'number_of_nights' => $tour->number_of_nights,
                'requires_visa' => false
            ]);
            
            TourDate::factory(4, ['tour_id' => $tour])->state(new Sequence(function(Sequence $sequence) use($tour) {
                $base = now()->addDays($sequence->index * ($tour->number_of_nights + 1));
                return [
                    'start_date' => $base->format('Y-m-d'),
                    'end_date' => $base->addDays($tour->number_of_nights + 1)->format('Y-m-d')
                ];
            }))->create();

            \App\Jobs\UpdateCurrencyExchangeRates::dispatchSync();
            // Package::factory(3);
            Package::factory(2, ['tour_id' => $tour->id])
                ->state(new Sequence(fn ($sequence) => ['order' => $sequence->index + 1]))
                ->afterCreating(function (Package $package) use(&$tourFactory, &$tour) {
                    // assigning hotels
                    $hotels = Hotel::factory(1, ['location_id' => $tourFactory->destination])->create();
                    $package->hotels()->attach($hotels, [
                        'room_service_type' => RoomServiceType::BED_AND_BREAKFAST,
                        'number_of_nights' => $tour->number_of_nights
                    ]);
                    // assigning pricings
                    foreach ($tour->dates()->get() as $date) {
                        foreach ([RoomType::Single, RoomType::Double] as $type) {
                            Pricing::factory(2, ['tour_date_id' => $date->getKey(), 'package_id' => $package->getKey()])->withRoomType($type)->create();
                        }
                    }
                })
                ->create();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
