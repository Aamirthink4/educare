<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriQuotaContent extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status'
    ];
}
