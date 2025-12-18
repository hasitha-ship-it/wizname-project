<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'monthly_price',
        'yearly_price',
        'ssd_storage',
        'bandwidth',
        'websites',
        'free_ssl',
        'daily_backup',
        'priority_support',
        'ram',
        'storage',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'free_ssl' => 'boolean',
        'daily_backup' => 'boolean',
        'priority_support' => 'boolean',
        'is_active' => 'boolean',
        'monthly_price' => 'decimal:2',
        'yearly_price' => 'decimal:2',
    ];

    // Scopes
    public function scopeShared($query)
    {
        return $query->where('type', 'shared');
    }

    public function scopeDedicated($query)
    {
        return $query->where('type', 'dedicated');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
