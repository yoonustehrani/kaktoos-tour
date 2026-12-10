<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    #[Scope]
    protected function unexpired(Builder $builder)
    {
        return $builder->where('expires_at', '>=', now());
    }
}
