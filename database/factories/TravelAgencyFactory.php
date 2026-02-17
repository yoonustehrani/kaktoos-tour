<?php

namespace Database\Factories;

use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TravelAgency>
 */
class TravelAgencyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $city = City::whereCountryCode('IR')->where('name', 'not like', '%sland%')->inRandomOrder()->first();
        return [
            'name' => trim(
                implode(' ', [
                    $city->name_fa,
                    fake()->randomElement(['سیر', 'سفر', 'گشت']),
                    fake()->randomElement(['ایران زمین', 'پارس', 'مهر', 'سپهر', null])
                ])
            ),
            'phone_number' => fake()->phoneNumber(),
            'city_id' => $city
        ];
    }
}
