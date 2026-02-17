<?php

namespace Database\Factories;

use App\Enums\Currency;
use App\Enums\RoomServiceType;
use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pricing>
 */
class PricingFactory extends Factory
{
    public int $producedCount = 0;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $this->producedCount++;

        $currency = $this->producedCount == 1 ? Currency::IRT : Currency::USD;
        // fake()->unique()->randomElement(array_filter(Currency::cases(), fn($c) => $c !== Currency::IRT));
        $price = $currency == Currency::IRT ? random_int(10, 100) * 1_000_000 : random_int(5, 20) * 100;
        return [
            'price_in_irt' => $currency == Currency::IRT ? $price : null,
            'price' => $price,
            'currency' => $currency
        ];
    }

    public function withRoomType(RoomType $roomType)
    {
        return $this->state(fn(array $state) => ['room_type' => $roomType]);
    }
}
