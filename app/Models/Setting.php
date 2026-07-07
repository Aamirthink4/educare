<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'restaurant_name',
        'logo',
        'email',
        'phone',
        'address',
        'currency',
        'tax',
        'opening_hours'
    ];
}
