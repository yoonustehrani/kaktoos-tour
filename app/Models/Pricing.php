<?php

namespace App\Models;

use Database\Factories\PricingFactory;
use App\Enums\Currency;
use App\Enums\RoomServiceType;
use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    /** @use HasFactory<PricingFactory> */
    use HasFactory;

    protected $appends = ['displayed_price'];

    protected static function booted()
    {
        static::saving(function ($pricing) {
            if ($pricing->currency !== Currency::IRT) {
                $rate = CurrencyExchangeRate::where('currency', $pricing->currency)
                    ->latest()
                    ->value('rate_to_irt');

                $pricing->price_in_irt = $rate
                    ? $pricing->price * $rate
                    : null;
            } else {
                $pricing->price_in_irt = $pricing->price;
            }
        });
    }

    public function casts()
    {
        return [
            'currency' => Currency::class,
            'room_type' => RoomType::class,
            'room_service_type' => RoomServiceType::class
        ];
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function getDisplayedPriceAttribute(): string
    {
        return number_format($this->price) . ' ' . $this->currency?->getLabel();
    }
}
