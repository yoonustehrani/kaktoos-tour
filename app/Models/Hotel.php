<?php

namespace App\Models;

use App\Enums\HotelGrade;
use App\Traits\HasMedia;
use Database\Factories\HotelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Hotel extends Model
{
    use HasMedia;

    public $timestamps = false;

    #[Override]
    protected function casts()
    {
        return [
            'grade' => HotelGrade::class
        ];
    }

    public function cover_image()
    {
        return $this->mediumCollection('cover_image');
    }

    public function gallery()
    {
        return $this->mediaCollection('gallery');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
