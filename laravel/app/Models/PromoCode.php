<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'expire_date',
        'max_uses',
        'current_uses',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'expire_date' => 'date',
        'is_active' => 'boolean',
        'discount_value' => 'decimal:2',
    ];

    // Relationships
    public function extensions()
    {
        return $this->hasMany(PromoCodeExtension::class);
    }

    public function usages()
    {
        return $this->hasMany(PromoCodeUsage::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNotExpired($query)
    {
        return $query->where('expire_date', '>=', Carbon::today());
    }

    public function scopeValid($query)
    {
        return $query->active()->notExpired();
    }

    // Methods
    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        if (Carbon::parse($this->expire_date)->isPast()) {
            return false;
        }

        if ($this->max_uses && $this->current_uses >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function canBeUsed()
    {
        return $this->isValid();
    }

    public function calculateDiscount($price)
    {
        if ($this->discount_type === 'percentage') {
            return ($price * $this->discount_value) / 100;
        }

        // Fixed amount
        return min($this->discount_value, $price);
    }

    public function appliesToExtension($extension)
    {
        return $this->extensions()->where('extension', $extension)->exists();
    }

    public function incrementUsage()
    {
        $this->increment('current_uses');
    }
}
