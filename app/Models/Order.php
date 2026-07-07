<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_phone',
        'subtotal',
        'tax',
        'total',
        'payment_method',
        'payment_status',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
