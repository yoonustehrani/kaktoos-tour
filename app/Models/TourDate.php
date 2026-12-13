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
        $cheapest = $this->pricings()
            ->where('room_type', '1B')
            ->get()
            ->groupBy('package_id')
            ->map(fn ($items) => [
                'total' => $items->sum('price_in_irt'),
                'items' => $items,
            ])
            ->sortBy('total')
            ->first();

        $this->fill([
            'min_adult_price' => $cheapest['total'] ?? null,
            'min_adult_price_display' => $cheapest
                ? $cheapest['items']->pluck('displayed_price')->implode(' + ')
                : null,
        ]);
    }
}
