<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'role',
        'is_super_admin',
        'phone_number',
        'street_address',
        'street_address_2',
        'city',
        'state',
        'postcode',
        'country',
        'password',
        'currency',
        'language',
        'suspended_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'last_logout_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    /**
     * Relationship with Orders
     */
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    /**
     * Check if user is a paid user (has placed at least one order)
     */
    public function isPaidUser()
    {
        return $this->orders()->where('status', 'paid')->exists();
    }

    /**
     * Check if user is currently active (logged in)
     */
    public function isActive()
    {
        if ($this->last_login_at && $this->last_logout_at) {
            return $this->last_login_at->greaterThan($this->last_logout_at);
        } elseif ($this->last_login_at && !$this->last_logout_at) {
            return true;
        }
        return false;
    }

    /**
     * Check if user is suspended
     */
    public function isSuspended()
    {
        return $this->suspended_at !== null;
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'admin' && $this->is_super_admin == 1;
    }
}
