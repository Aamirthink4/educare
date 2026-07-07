<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyOffer extends Model
{
    protected $fillable = [
        'menu_item_id',
        'discount_percent',
        'offer_date',
        'image',
        'status'
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    protected $casts = [
        'offer_date' => 'date',
    ];
}
