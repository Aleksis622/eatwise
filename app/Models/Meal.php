<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'name',
        'category',
        'water_ml',
        'protein',
        'fat',
        'carbs',
        'calories'
    ];
}
