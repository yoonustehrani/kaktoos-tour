<?php

namespace App\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasMedia;

    public $timestamps = false;
    protected $primaryKey = 'code';
    protected $keyType = 'string';
    public $incrementing = false;

    public function locations()
    {
        return $this->hasMany(Location::class, 'country_code');
    }

    public function gallery()
    {
        return $this->mediaCollection('gallery');
    }
}
