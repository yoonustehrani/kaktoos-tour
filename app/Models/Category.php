<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $appends = ['image_url'];

    public function classification()
    {
        return $this->belongsTo(Classification::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_src ? asset('storage/' . $this->image_src) : null;
    }
}
