<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class)->withPivot(['number_of_nights', 'room_service_type', 'order']);
    }

    // public function dates()
    // {
    //     return $this->belongsToMany(TourDate::class);
    // }

    public function pricings()
    {
        return $this->hasMany(Pricing::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }
}
