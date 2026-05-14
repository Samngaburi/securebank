<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'user_id', 'type', 'account_number', 'balance', 'apy', 'status'
    ];

    /**
     * Auto-generate the sequential account number after creation
     */
    protected static function booted()
    {
        static::created(function ($account) {
            // This takes the ID (e.g., 5) and makes it 0000000005
            $account->account_number = str_pad($account->id, 10, '0', STR_PAD_LEFT);
            $account->save();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}