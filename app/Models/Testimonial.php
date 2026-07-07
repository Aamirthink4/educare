<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudyAbroadCountry;


class Testimonial extends Model
{
     protected $fillable = [
        'study_abroad_country_id',
        'name',
        'message',
        'image',
        'rating',
        'status'
    ];

    protected $casts = [
    'rating' => 'integer',
];

public function country()
{
    return $this->belongsTo(StudyAbroadCountry::class, 'study_abroad_country_id');
}

}
