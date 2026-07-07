<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriSeatState extends Model
{
    protected $fillable = [
        'state',
        'seats',
        'status'
    ];
}
