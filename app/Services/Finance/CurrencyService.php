<?php

namespace App\Services\Finance;

use App\Models\FinanceExchangeRate;

class CurrencyService
{
    public function getRate(
        string $baseCurrency = 'USD',
        string $targetCurrency = 'KHR'
    ): float {
        $rate = FinanceExchangeRate::query()
            ->where('user_id', SharedFinanceService::OWNER_ID)
            ->where('base_currency', $baseCurrency)
            ->where('target_currency', $targetCurrency)
            ->whereDate('effective_date', '<=', today())
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->value('rate');

        return (float) ($rate ?: 4100);
    }

    public function toUsd(
        float $amount,
        string $currency,
        float $rate
    ): float {
        if ($currency === 'USD') {
            return round($amount, 2);
        }

        if ($currency === 'KHR') {
            return round($amount / $rate, 2);
        }

        return 0;
    }
}
