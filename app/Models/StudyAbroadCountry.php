<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyAbroadCountry extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image1',
        'image2',
        'flag',
        'status',
    ];

    public function colleges()
    {
        return $this->hasMany(College::class);
    }
}
