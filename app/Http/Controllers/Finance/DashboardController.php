<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceSetting;
use App\Services\Finance\SharedFinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $ownerId = $shared->ownerId();

        // Get or create the single shared finance setting.
        // Initial Opening Balance is USD 0.00.
        $financeSetting = FinanceSetting::firstOrCreate(
            ['owner_id' => $ownerId],
            [
                'opening_balance_usd' => 0,
                'updated_by' => null,
            ]
        );

        $openingBalance = (float) $financeSetting->opening_balance_usd;

        // Transactions created by either authorized admin.
        $transactions = $shared->transactions();

        // All-time totals.
        $totalIncome = (float) (clone $transactions)
            ->where('type', 'income')
            ->sum('amount_usd_snapshot');

        $totalExpenses = (float) (clone $transactions)
            ->where('type', 'expense')
            ->sum('amount_usd_snapshot');

        // Opening Balance + Income - Expenses.
        $availableBalance = round(
            $openingBalance + $totalIncome - $totalExpenses,
            2
        );

        // Keep the old variable available for existing Blade references.
        $totalBalance = $availableBalance;

        // Current month totals.
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $monthlyIncome = (float) (clone $transactions)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount_usd_snapshot');

        $monthlyExpenses = (float) (clone $transactions)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount_usd_snapshot');

        // Monthly savings excludes opening balance.
        $monthlySavings = round(
            $monthlyIncome - $monthlyExpenses,
            2
        );

        // Recent shared transactions.
        $recentTransactions = (clone $transactions)
            ->with(['category', 'paymentMethod', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        // Last 6 months chart.
        $chartLabels = [];
        $chartIncome = [];
        $chartExpenses = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()
                ->startOfMonth()
                ->subMonths($i);

            $chartLabels[] = $month->format('M Y');

            $chartIncome[] = round(
                (float) (clone $transactions)
                    ->where('type', 'income')
                    ->whereYear('transaction_date', $month->year)
                    ->whereMonth('transaction_date', $month->month)
                    ->sum('amount_usd_snapshot'),
                2
            );

            $chartExpenses[] = round(
                (float) (clone $transactions)
                    ->where('type', 'expense')
                    ->whereYear('transaction_date', $month->year)
                    ->whereMonth('transaction_date', $month->month)
                    ->sum('amount_usd_snapshot'),
                2
            );
        }

        return view('finance.dashboard', compact(
            'openingBalance',
            'availableBalance',
            'totalIncome',
            'totalExpenses',
            'totalBalance',
            'monthlyIncome',
            'monthlyExpenses',
            'monthlySavings',
            'recentTransactions',
            'chartLabels',
            'chartIncome',
            'chartExpenses'
        ));
    }

    /**
     * Update the shared opening balance.
     */
    public function updateOpeningBalance(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $validated = $request->validate([
            'opening_balance_usd' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999999',
            ],
        ]);

        FinanceSetting::updateOrCreate(
            [
                'owner_id' => $shared->ownerId(),
            ],
            [
                'opening_balance_usd' => $validated['opening_balance_usd'],
                'updated_by' => $request->user()->id,
            ]
        );

        return redirect()
            ->route('admin.finance.dashboard')
            ->with('success', 'Shared opening balance updated successfully.');
    }
}
