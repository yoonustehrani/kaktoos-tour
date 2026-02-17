<?php

namespace Database\Factories;

use App\Enums\TourStatus;
use App\Enums\TourType;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tour>
 */
class TourFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            
        ];
    }

    public function withType(TourType $tourType)
    {
        return $this->state(function (array $state) use($tourType) {
            switch ($tourType) {
                case TourType::ONEDAY:
                case TourType::INBOUND:
                    $location = Location::whereCountryCode('IR')->notOrigin()->inRandomOrder()->firstOrFail();
                    break;
                case TourType::OUTBOUND:
                    $location = Location::where('country_code', '<>', 'IR')->notOrigin()->inRandomOrder()->firstOrFail();
                    break;
            }
            $number_of_nights = $tourType === TourType::ONEDAY ? 0 : random_int(1, 12);
            $title = 'تور ' . ($number_of_nights + 1) . 'روزه ' . $location->name_fa;
            return [
                'type' => $tourType,
                'destination' => $location,
                'origin_id' => Location::whereCountryCode('IR')->origin()->inRandomOrder()->firstOrFail(),
                'number_of_nights' => $number_of_nights,
                'title' => $title,
                'slug' => slugify($title),
                'status' => TourStatus::CONFIRMED
            ];
        });
    }
}
