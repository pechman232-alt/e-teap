<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceSetting extends Model
{
    protected $fillable = [
        'owner_id',
        'opening_balance_usd',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'owner_id' => 'integer',
            'opening_balance_usd' => 'decimal:2',
            'updated_by' => 'integer',
        ];
    }

    /**
     * Shared Finance owner.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Admin who last updated the opening balance.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
