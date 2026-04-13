<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'phone',
        'email',
        'address',
        'instagram',
        'tiktok',
        'facebook',
        'google_maps_embed',
        'google_maps_link',
        'meta_title',
        'meta_description',
    ];
}
