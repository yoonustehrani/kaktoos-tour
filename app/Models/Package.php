<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    /** @use HasFactory<\Database\Factories\PackageFactory> */
    use HasFactory;

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class);
    }

    // public function dates()
    // {
    //     return $this->belongsToMany(TourDate::class);
    // }

    public function pricings()
    {
        return $this->hasMany(Pricing::class);
    }
}
