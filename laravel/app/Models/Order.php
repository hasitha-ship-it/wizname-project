<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'subtotal',
        'domain_cost',
        'hosting_cost',
        'domain_total',
        'icann_fees',
        'hosting_total',
        'discount',
        'total',
        'payment_method',
        'billing_info',
        'notes',
        'paid_at',
    ];

    protected $casts = [
        'billing_info' => 'array',
        'paid_at' => 'datetime',
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with OrderItems
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get domains from order items
     */
    public function getDomains()
    {
        return $this->items()->where('type', 'domain')->pluck('item_name')->toArray();
    }

    /**
     * Get hosting plans from order items
     */
    public function getHostingPlans()
    {
        return $this->items()->where('type', 'hosting')->pluck('item_name')->toArray();
    }

    /**
     * Generate unique order number in WIZ-ORD-### format
     */
    public static function generateOrderNumber()
    {
        // Get the latest order number
        $latestOrder = self::orderBy('id', 'desc')->first();
        
        if ($latestOrder && preg_match('/WIZ-ORD-(\d+)/', $latestOrder->order_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }
        
        return 'WIZ-ORD-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
