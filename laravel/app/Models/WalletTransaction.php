<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'transaction_type',
        'status',
        'description',
        'order_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related order (if any)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Mark transaction as completed
     */
    public function markCompleted()
    {
        $this->update(['status' => 'COMPLETED']);
        return $this;
    }

    /**
     * Mark transaction as failed
     */
    public function markFailed()
    {
        $this->update(['status' => 'FAILED']);
        return $this;
    }
}
