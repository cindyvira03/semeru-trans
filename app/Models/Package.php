<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'duration',
        'description',
        'itinerary',
        'facilities',
        'image',
        'is_featured',
        'meta_title',
        'meta_description',
    ];
}
