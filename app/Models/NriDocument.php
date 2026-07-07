<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriDocument extends Model
{
    protected $fillable = [
        'document',
        'status'
    ];
}
