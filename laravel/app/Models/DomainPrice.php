<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'tld',
        'registration_price',
        'renewal_price',
        'icann_fee',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'registration_price' => 'decimal:2',
        'renewal_price' => 'decimal:2',
        'icann_fee' => 'decimal:2',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get only active TLDs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('tld');
    }

    /**
     * Scope to filter by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get formatted registration price
     */
    public function getFormattedRegistrationPriceAttribute()
    {
        return '$' . number_format($this->registration_price, 2);
    }

    /**
     * Get formatted renewal price
     */
    public function getFormattedRenewalPriceAttribute()
    {
        return '$' . number_format($this->renewal_price, 2);
    }

    /**
     * Get formatted ICANN fee
     */
    public function getFormattedIcannFeeAttribute()
    {
        return '$' . number_format($this->icann_fee, 2);
    }

    /**
     * Get total first year cost
     */
    public function getTotalFirstYearAttribute()
    {
        return number_format($this->registration_price + $this->icann_fee, 2);
    }
}
