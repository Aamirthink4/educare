<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'menu_item_id',
        'images',
        'status',
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
