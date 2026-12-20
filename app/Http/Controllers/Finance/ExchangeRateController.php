<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceExchangeRate;
use Illuminate\Http\Request;

class ExchangeRateController extends Controller
{
    public function index(Request $request)
    {
        $rates = FinanceExchangeRate::where('user_id', $request->user()->id)
            ->orderByDesc('effective_date')->orderByDesc('id')->get();

        return view('finance.exchange-rates.index', compact('rates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rate' => ['required', 'numeric', 'gt:0', 'max:99999999999999'],
            'effective_date' => ['required', 'date'],
        ]);

        FinanceExchangeRate::create([
            'user_id' => $request->user()->id,
            'base_currency' => 'USD',
            'target_currency' => 'KHR',
            'rate' => $data['rate'],
            'effective_date' => $data['effective_date'],
        ]);

        return back()->with('success', 'Exchange rate saved. New transactions will use the applicable rate.');
    }
}
