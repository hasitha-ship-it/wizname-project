<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'domain',
        'plan',
        'status',
        'price',
        'billing_cycle',
        'next_due_date',
        'expiry_date',
    ];

    protected $casts = [
        'next_due_date' => 'datetime',
        'expiry_date' => 'datetime',
    ];

    /**
     * Get the user that owns the hosting
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status attribute with automatic expiry detection
     */
    public function getStatusAttribute($value)
    {
        // If expiry date has passed, show as expired
        if ($this->expiry_date && $this->expiry_date->isPast()) {
            return 'expired';
        }
        
        return $value;
    }
}
