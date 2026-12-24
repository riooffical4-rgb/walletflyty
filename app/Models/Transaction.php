<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'status',
        'description',
        'wallet_id',
        'related_transaction_id',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
    ];

    /**
     * Get the wallet that owns the transaction.
     */
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Get the related transaction (for transfers).
     */
    public function relatedTransaction()
    {
        return $this->hasOne(Transaction::class, 'id', 'related_transaction_id');
    }

    /**
     * Get the top-up record associated with this transaction.
     */
    public function topUp()
    {
        return $this->hasOne(TopUp::class);
    }

    /**
     * Get the withdrawal record associated with this transaction.
     */
    public function withdrawal()
    {
        return $this->hasOne(Withdrawal::class);
    }
}