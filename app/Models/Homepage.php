<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homepage extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_button_text',
        'hero_button_link',
        'car_section_title',
        'package_section_title',
        'destination_section_title',
        'cta_title',
        'cta_description',
        'cta_button_text',
        'cta_button_link',
        'meta_title',
        'meta_description',
    ];
}
