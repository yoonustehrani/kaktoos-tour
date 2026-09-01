<?php

namespace App\Models;

use App\Enums\TourDateStatus;
use App\Traits\HasMetaProperty;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use function Symfony\Component\Clock\now;

class TourDate extends Model
{
    use HasMetaProperty, HasFactory;
    protected $fillable = ['status', 'start_date', 'end_date', 'capacity'];
    
    public function casts()
    {
        return [
            'status' => TourDateStatus::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'pricings');
    }

    public function pricings()
    {
        return $this->hasMany(Pricing::class);
    }

    #[Scope]
    public function active(Builder $builder)
    {
        $builder->where('start_date', '>', now()->format('Y-m-d'));
    }
}
