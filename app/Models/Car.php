<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'service_type',
        'duration',
        'area',
        'description',
        'include',
        'exclude',
        'notes',
        'image',
        'is_available',
        'is_featured',
        'meta_title',
        'meta_description',
    ];
}
