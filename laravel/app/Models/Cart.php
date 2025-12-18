<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $table = 'cart';

    protected $fillable = [
        'user_id',
        'session_id',
        'domain',
        'price',
        'renewal_price',
        'tld',
        'hosting_type',
        'hosting_plan',
        'hosting_price',
        'registration_years',
        'promo_code_id',
        'discount_amount',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'renewal_price' => 'decimal:2',
    ];

    /**
     * Get the user that owns the cart item
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the domain price from domain_prices table
     */
    public function domainPrice(): BelongsTo
    {
        return $this->belongsTo(\App\Models\DomainPrice::class, 'tld', 'tld');
    }

    /**
     * Get the promo code associated with the cart item
     */
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(\App\Models\PromoCode::class, 'promo_code_id');
    }

    /**
     * Scope to get cart items for a specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to get cart items for a specific session
     */
    public function scopeForSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Get total price for cart items
     */
    public static function getTotal($userId = null, $sessionId = null)
    {
        $query = self::query();
        
        if ($userId) {
            $query->where('user_id', $userId);
        } elseif ($sessionId) {
            $query->where('session_id', $sessionId);
        }
        
        return $query->sum('price');
    }

    /**
     * Get cart item count
     */
    public static function getCount($userId = null, $sessionId = null)
    {
        $query = self::query();
        
        if ($userId) {
            $query->where('user_id', $userId);
        } elseif ($sessionId) {
            $query->where('session_id', $sessionId);
        }
        
        return $query->count();
    }
}
