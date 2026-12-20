<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeddingGift extends Model
{
    protected $fillable = [
        'user_id',
        'guest_id',
        'payment_method_id',
        'finance_transaction_id',
        'amount_usd',
        'amount_khr',
        'exchange_rate_snapshot',
        'total_usd_snapshot',
        'gift_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount_usd' => 'decimal:2',
            'amount_khr' => 'decimal:2',
            'exchange_rate_snapshot' => 'decimal:4',
            'total_usd_snapshot' => 'decimal:2',
            'gift_date' => 'date',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(
            FinancePaymentMethod::class,
            'payment_method_id'
        );
    }

    public function financeTransaction(): BelongsTo
    {
        return $this->belongsTo(
            FinanceTransaction::class,
            'finance_transaction_id'
        );
    }
}
