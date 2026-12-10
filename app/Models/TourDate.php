<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\TourDateStatus;
use App\Traits\HasMetaProperty;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

use function Symfony\Component\Clock\now;

class TourDate extends Model
{
    use HasMetaProperty, HasFactory;
    protected $fillable = ['tour_id', 'status', 'start_date', 'end_date', 'capacity'];

    public $timestamps = false;
    
    // public function casts()
    // {
    //     return [
    //         'start_date' => 'date',
    //         'end_date' => 'date',
    //     ];
    // }
    #[Override]
    protected static function booted()
    {
        static::saving(function(TourDate $tourDate) {
            $tourDate->updateMinAdultPrice();
        });
    }


    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'pricings')->withPivot(['price', 'currency', 'room_type']);
    }

    public function pricings()
    {
        return $this->hasMany(Pricing::class);
    }

    #[Scope]
    protected function scopeActive(Builder $builder)
    {
        $builder->where('start_date', '>', now()->format('Y-m-d'));
    }

    /**
     * Recalculates and updates min_adult_price and min_adult_price_display.
     */
    public function updateMinAdultPrice(): void
    {
        $pricings = $this->pricings()
            ->where('room_type', '1B')
            ->get();

        $totalIrtPrice = $pricings->sum('price_in_irt');

        $displayString = $pricings->pluck('displayed_price')->implode(' + ');

        $this->fill([
            'min_adult_price' => $totalIrtPrice ?: null,
            'min_adult_price_display' => $displayString,
        ]);
    }
}
