<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyAbroad extends Model
{
    protected $fillable = [
        'banner_image',
        'banner_title',
        'banner_subtitle',
        'mbbs_admission_title',
        'mbbs_admission_description',
        'status'
    ];
}
