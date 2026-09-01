<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    public $timestamps = false;

    public function getLabelAttribute()
    {
        return $this->name_fa ?: $this->name;
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code');
    }
}
