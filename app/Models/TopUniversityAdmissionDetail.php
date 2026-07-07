<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUniversityAdmissionDetail extends Model
{
    protected $table = 'top_university_admission_details';

    protected $fillable = [
        'university_name',
        'country',
        'institute_type',
        'establishment',
        'mbbs_seats',
        'admission_process',
        'tuition_fees',
        'expected_neet_score',
        'status'
    ];
}