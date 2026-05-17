<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = [
        'condition_temperature_min',
        'condition_temperature_max',
        'condition_humidity_min',
        'condition_humidity_max',
        'condition_location',
        'condition_lighting',
        'recommendation_text'
    ];
}
