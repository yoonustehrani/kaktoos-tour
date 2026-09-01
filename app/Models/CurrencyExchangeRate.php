<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CurrencyExchangeRate extends Model
{
    protected $fillable = ['currency', 'rate_to_irt'];
    protected $primaryKey = 'currency';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    public function casts()
    {
        return [
            'currency' => Currency::class
        ];
    }

    protected static function booted()
    {
        static::created(function ($rate) {
            if ($rate->rate_to_irt !== null) {
                self::updateFuturePricings($rate);
            }
        });

        static::updated(function ($rate) {
            self::updateFuturePricings($rate);
        });
    }

    protected static function updateFuturePricings($rate)
    {
        DB::table('pricings as p')
            ->join('tour_dates as td', 'p.tour_date_id', '=', 'td.id')
            ->where('p.currency', $rate->currency)
            ->whereDate('td.start_date', '>', now())
            ->update([
                'p.price_in_irt' => DB::raw("p.price * {$rate->rate_to_irt}")
            ]);
    }
}
