<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriService extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status'
    ];
}
