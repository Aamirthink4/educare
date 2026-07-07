<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbbsFeeComparison extends Model
{
    protected $fillable = [
        'university',
        'country',
        'fees_abroad',
        'fees_india',
        'status'
    ];
}
