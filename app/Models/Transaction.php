<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
    'user_id', 
    'account_id', 
    'type', 
    'amount', 
    'status', 
    'transaction_number',
    'description',
    'source_bank',
    'source_account',
    'target_bank',
    'target_account',
    
];

    /**
     * Get the user that owns the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the account associated with the transaction.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
    
}