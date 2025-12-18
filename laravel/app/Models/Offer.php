<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'hosting_id',
        'domain',
        'offer_price',
        'message',
        'status',
        'source',
    ];

    /**
     * Get the sender (who made the offer)
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver (domain owner)
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Get the hosting/domain
     */
    public function hosting()
    {
        return $this->belongsTo(Hosting::class);
    }
}
