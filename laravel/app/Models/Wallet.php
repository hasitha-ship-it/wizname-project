<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_balance',
    ];

    protected $casts = [
        'current_balance' => 'decimal:2',
    ];

    /**
     * Get the user that owns the wallet
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transactions for this wallet
     */
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'user_id', 'user_id');
    }

    /**
     * Add funds to wallet
     */
    public function credit($amount, $description = null)
    {
        $this->increment('current_balance', $amount);
        return $this;
    }

    /**
     * Deduct funds from wallet
     */
    public function debit($amount, $description = null)
    {
        if ($this->current_balance < $amount) {
            throw new \Exception('Insufficient balance');
        }
        
        $this->decrement('current_balance', $amount);
        return $this;
    }

    /**
     * Check if wallet has sufficient balance
     */
    public function hasSufficientBalance($amount)
    {
        return $this->current_balance >= $amount;
    }
}
