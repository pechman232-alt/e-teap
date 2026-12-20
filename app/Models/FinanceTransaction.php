<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceTransaction extends Model
{
    protected $table = 'finance_transactions';

    protected $fillable = [
        'user_id',
        'category_id',
        'payment_method_id',
        'type',
        'amount',
        'currency',
        'exchange_rate_snapshot',
        'amount_usd_snapshot',
        'transaction_date',
        'description',
        'reference_number',
        'attachment_path',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'exchange_rate_snapshot' => 'decimal:4',
            'amount_usd_snapshot' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            FinanceCategory::class,
            'category_id'
        );
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(
            FinancePaymentMethod::class,
            'payment_method_id'
        );
    }
}
