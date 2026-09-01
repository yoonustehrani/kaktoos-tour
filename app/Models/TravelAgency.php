<?php

namespace App\Models;

use Database\Factories\TravelAgencyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelAgency extends Model
{
    /** @use HasFactory<TravelAgencyFactory> */
    use HasFactory;

    public $timestamps = false;
}
