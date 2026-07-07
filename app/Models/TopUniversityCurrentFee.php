<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUniversityCurrentFee extends Model
{
     protected $table = 'top_university_current_fees';

    protected $fillable = [
        'university',
        'country',
        'fees_inr',
        'fees_usd',
        'year',
        'status'
    ];
}
