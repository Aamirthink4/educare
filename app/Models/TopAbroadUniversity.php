<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopAbroadUniversity extends Model
{
    protected $table = 'top_abroad_universities';
    protected $fillable = [
        'university',
        'college_type',
        'tuition_fees',
        'remarks',
        'status'
    ];
}
