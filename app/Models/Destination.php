<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Destination extends Pivot
{
    public $timestamps = false;
    public $table = 'destinations';
}