<?php

namespace App\Models;

use App\Enums\LocationType;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasMedia;
    
    public $timestamps = false;
    public function casts(): array
    {
        return [
            'type' => LocationType::class
        ];
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function toursFrom()
    {
        return $this->hasMany(Tour::class, 'origin_id');
    }

    public function tours()
    {
        return $this->belongsToMany(Tour::class, 'destinations')
            ->withPivot(['number_of_nights', 'requires_visa', 'visa_preparation_days']);
    }

    #[Scope]
    protected function scopeOrigin(Builder $builder)
    {
        $builder->where($builder->qualifyColumn('type'), '<>', LocationType::DESTINATION);
    }

    #[Scope]
    protected function scopeNotOrigin(Builder $builder)
    {
        $builder->where($builder->qualifyColumn('type'), '<>', LocationType::ORIGIN);
    }

    public function gallery()
    {
        return $this->mediaCollection('gallery');
    }
}
