<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbbsCountryFee extends Model
{
    protected $fillable = [
        'country',
        'total_fee',
        'duration',
        'medium',
        'status'
    ];
}
