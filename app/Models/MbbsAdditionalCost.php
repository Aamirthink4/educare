<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MbbsAdditionalCost extends Model
{
    protected $fillable = [
        'title',
        'amount',
        'status'
    ];
}
