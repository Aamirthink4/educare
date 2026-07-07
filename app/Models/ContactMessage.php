<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country_id',
        'message'
    ];

    public function country()
    {
        return $this->belongsTo(StudyAbroadCountry::class, 'country_id');
    }
}
