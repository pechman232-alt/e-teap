<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Finance Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * User finance transactions.
     */
    public function financeTransactions(): HasMany
    {
        return $this->hasMany(FinanceTransaction::class);
    }

    /**
     * User finance categories.
     */
    public function financeCategories(): HasMany
    {
        return $this->hasMany(FinanceCategory::class);
    }

    /**
     * User finance payment methods.
     */
    public function financePaymentMethods(): HasMany
    {
        return $this->hasMany(FinancePaymentMethod::class);
    }

    /**
     * User finance exchange rates.
     */
    public function financeExchangeRates(): HasMany
    {
        return $this->hasMany(FinanceExchangeRate::class);
    }
}
