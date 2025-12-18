<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $casts = [
        'metadata' => 'array',
    ];

    protected $fillable = [
        'order_id',
        'type',
        'item_name',
        'years',
        'price',
        'discount_amount',
    ];

    /**
     * Relationship with Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
