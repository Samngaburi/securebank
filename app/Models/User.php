<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'transaction_pin',
        'national_id_path',
        'selfie_path',
        'status',
        // 'account_number', 'is_linked', and 'balance' are moved to the Accounts table
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'transaction_pin',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'transaction_pin' => 'hashed',
    ];

    /**
     * Relationship: A user can own multiple bank accounts (Checking/Savings)
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    /**
     * Legacy Relationship: Transactions linked directly to user profile
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}