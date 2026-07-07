<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Counselling extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'step_number',
        'status'
    ];
}
