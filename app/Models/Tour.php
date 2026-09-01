<?php

namespace App\Models;

use Database\Factories\TourFactory;
use App\Enums\TourPaymentType;
use App\Enums\TourStatus;
use App\Enums\TourType;
use App\Traits\HasMetaProperty;
use App\Traits\HasUniqueSlug;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasUniqueSlug, HasMetaProperty, HasFactory, HasUuids;

    protected $fillable = ['title', 'number_of_nights', 'slug', 'status', 'type', 'payment_type'];

    protected function casts(): array
    {
        return [
            'type' => TourType::class,
            'status' => TourStatus::class,
            'payment_type' => TourPaymentType::class
        ];
    }

    public function travel_agency()
    {
        return $this->belongsTo(TravelAgency::class);
    }

    public function departure_airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function return_airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function origin()
    {
        return $this->belongsTo(Location::class);
    }

    public function destinations()
    {
        return $this->belongsToMany(Location::class, 'destinations')
            // ->using(Destination::class)
            ->withPivot(['number_of_nights', 'requires_visa', 'visa_preparation_days']);
    }

    public function dates()
    {
        return $this->hasMany(TourDate::class);
    }

    public function active_dates()
    {
        return $this->dates()->active();
    }

    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    // public function isInstallmentsAvailable()
    // {
        
    // }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
