<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceEnquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'nationality',
        'service_id',
        'message',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
