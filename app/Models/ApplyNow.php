<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyNow extends Model
{
    protected $table = 'apply_now';

    protected $fillable = [
        'name','father_name','dob','gender','nationality','category','is_pwd',
        'phone','email','parent_mobile','has_aadhaar','aadhaar_number',
        'permanent_address','correspondence_address','state','district','pincode',
        'class10_board','class10_year','class10_percentage',
        'class12_board','class12_year','class12_percentage',
        'subjects',
        'photo','signature','thumb','class10_certificate',
        'category_certificate','pwd_certificate','neet_certificate'
    ];
}
