<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'restaurant_name',
        'tagline',
        'email',
        'phone',
        'address',
        'logo',
        'facebook_url',
        'instagram_url',
        'website_url',
        'company_registration_number',
        'currency',
        'timezone',
        'hero_subtitle',
        'hero_heading',
        'hero_description',
        'hero_image',

        'welcome_heading',
        'welcome_description',
        'welcome_image',
        'welcome_image_2',
        'welcome_image_3',

        'story_heading',
        'story_description',
        'story_image',

        'reservation_heading',
        'reservation_description',
        'specialities_heading',
        'specialities_description',
        'popular_dishes_heading',
        'popular_dishes_description',
        'visit_us_heading',
        'visit_us_description',
        'seo_title',
        'seo_description',
        'og_image',
    ];
}