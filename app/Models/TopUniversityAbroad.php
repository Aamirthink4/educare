<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUniversityAbroad extends Model
{
    protected $table = 'top_universities_abroad';

    protected $fillable = [
        'university',
        'country',
        'fees',
        'status'
    ];
}
