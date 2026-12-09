<?php

namespace App\Models;

use Database\Factories\TourFactory;
use App\Enums\TourPaymentType;
use App\Enums\TourStatus;
use App\Enums\TourTravelType;
use App\Enums\TourType;
use App\Traits\HasMedia;
use App\Traits\HasMetaProperty;
use App\Traits\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasUniqueSlug, HasMetaProperty, HasFactory, HasUuids, HasMedia;


    #[Override]
    public function getFillable()
    {
        return [
            'title',
            'number_of_nights',
            'slug',
            'status',
            'type',
            'payment_type',
            'travel_type'
        ];
    }

    protected function casts(): array
    {
        return [
            'travel_type' => TourTravelType::class,
            'type' => TourType::class,
            'status' => TourStatus::class,
            'payment_type' => TourPaymentType::class
        ];
    }

    public function travel_agency()
    {
        return $this->belongsTo(TravelAgency::class);
    }

    public function airlines()
    {
        return $this->belongsToMany(Airline::class);
    }

    public function origin()
    {
        return $this->belongsTo(Location::class);
    }

    public function destinations()
    {
        return $this->belongsToMany(Location::class, 'destinations')
            ->withPivot(['number_of_nights', 'requires_visa', 'visa_preparation_days']);
    }

    public function dates()
    {
        return $this->hasMany(TourDate::class);
    }

    public function tourDates()
    {
        return $this->dates();
    }

    public function active_dates()
    {
        return $this->dates()->active();
    }

    public function cover_image()
    {
        return $this->mediumCollection('cover_image');
    }

    public function gallery()
    {
        return $this->mediaCollection('gallery');
    }

    #[Scope]
    protected function scopeActive(Builder $builder)
    {
        $builder->where($builder->qualifyColumn('status'), TourStatus::CONFIRMED);
    }

    // public function image()
    // {
    //     return $this->belongsTo(Image::class);
    // }

    // public function isInstallmentsAvailable()
    // {
        
    // }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
