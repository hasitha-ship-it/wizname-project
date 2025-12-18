<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromoCodeExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'promo_code_id',
        'extension'
    ];

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }
}
