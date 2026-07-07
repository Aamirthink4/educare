<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriAdmissionStep extends Model
{
    protected $fillable = [
        'step',
        'status'
    ];
}
