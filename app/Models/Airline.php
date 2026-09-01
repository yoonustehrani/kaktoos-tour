<?php

namespace App\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    use HasMedia;

    public $timestamps = false;

    protected $fillable = ['code','name','name_fa','icao','country_code', 'image_id'];

    public function logo()
    {
        return $this->mediumCollection('logo');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code');
    }

    public function getLabelAttribute()
    {
        return $this->name_fa ?: $this->name;
    }
}
