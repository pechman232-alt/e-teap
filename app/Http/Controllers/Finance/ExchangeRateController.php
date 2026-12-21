<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceExchangeRate;
use App\Services\Finance\SharedFinanceService;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    /**
     * Display shared exchange-rate history.
     */
    public function index(SharedFinanceService $shared)
    {
        $shared->authorize();

        $rates = FinanceExchangeRate::query()
            ->where('user_id', $shared->ownerId())
            ->where('base_currency', 'USD')
            ->where('target_currency', 'KHR')
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->get();

        return view('finance.exchange-rates.index', compact('rates'));
    }

    /**
     * Save a shared USD to KHR exchange rate.
     */
    public function store(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $data = $request->validate([
            'rate' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999999999999',
            ],

            'effective_date' => [
                'required',
                'date',
            ],
        ]);

        FinanceExchangeRate::create([
            'user_id' => $shared->ownerId(),
            'base_currency' => 'USD',
            'target_currency' => 'KHR',
            'rate' => $data['rate'],
            'effective_date' => $data['effective_date'],
        ]);

        return back()->with(
            'success',
            'Shared exchange rate saved. New transactions will use the applicable rate.'
        );
    }
}
