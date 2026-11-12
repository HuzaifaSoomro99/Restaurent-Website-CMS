<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'opening_time',
        'closing_time',
        'is_closed',
        'is_special',
        'special_date',
        'label',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'is_special' => 'boolean',
        'special_date' => 'date',
    ];
}
