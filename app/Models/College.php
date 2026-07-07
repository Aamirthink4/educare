<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $fillable = [
        'study_abroad_country_id',
        'name',
        'title',
        'description',
        'images',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'status' => 'boolean',
    ];

    public function country()
    {
        return $this->belongsTo(StudyAbroadCountry::class, 'study_abroad_country_id');
    }
}

