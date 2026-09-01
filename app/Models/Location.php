<?php

namespace App\Models;

use App\Enums\LocationType;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{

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

    #[Scope]
    protected function origin(Builder $builder)
    {
        $builder->where('type', '<>', LocationType::DESTINATION);
    }

    #[Scope]
    protected function notOrigin(Builder $builder)
    {
        $builder->where('type', '<>', LocationType::ORIGIN);
    }
}
