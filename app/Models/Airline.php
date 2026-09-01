<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    public $timestamps = false;

    protected $fillable = ['code','name','name_fa','icao','country_code', 'image_id'];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code');
    }
}
