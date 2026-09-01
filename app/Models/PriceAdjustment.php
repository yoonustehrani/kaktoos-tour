<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceAdjustment extends Model
{
    const UPDATED_AT = null;

    public function adjustable()
    {
        return $this->morphTo();
    }
}
