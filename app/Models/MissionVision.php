<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionVision extends Model
{
    use HasFactory;

    protected $table = 'mission_visions';

    protected $fillable = [
        'type',
        'title',
        'description',
        'status',
    ];

    /**
     * Scope for active records
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Helper: Check if Mission
     */
    public function isMission()
    {
        return $this->type === 'mission';
    }

    /**
     * Helper: Check if Vision
     */
    public function isVision()
    {
        return $this->type === 'vision';
    }
}