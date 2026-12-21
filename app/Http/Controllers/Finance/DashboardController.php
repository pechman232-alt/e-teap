<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Services\Finance\SharedFinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        SharedFinanceService $shared
    ) {
        // Allow both authorized admins to access shared finance.
        $shared->authorize();

        // Transactions created by either admin.
        $transactions = $shared->transactions();

        // All-time totals (converted to USD).
        $totalIncome = (clone $transactions)
            ->where('type', 'income')
            ->sum('amount_usd_snapshot');

        $totalExpenses = (clone $transactions)
            ->where('type', 'expense')
            ->sum('amount_usd_snapshot');

        $totalBalance = $totalIncome - $totalExpenses;

        // Current month totals.
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $monthlyIncome = (clone $transactions)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount_usd_snapshot');

        $monthlyExpenses = (clone $transactions)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->sum('amount_usd_snapshot');

        $monthlySavings = $monthlyIncome - $monthlyExpenses;

        // Recent transactions from both admins.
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
            $month = Carbon::now()->startOfMonth()->subMonths($i);

            $chartLabels[] = $month->format('M Y');

            $chartIncome[] = round(
                (clone $transactions)
                    ->where('type', 'income')
                    ->whereYear('transaction_date', $month->year)
                    ->whereMonth('transaction_date', $month->month)
                    ->sum('amount_usd_snapshot'),
                2
            );

            $chartExpenses[] = round(
                (clone $transactions)
                    ->where('type', 'expense')
                    ->whereYear('transaction_date', $month->year)
                    ->whereMonth('transaction_date', $month->month)
                    ->sum('amount_usd_snapshot'),
                2
            );
        }

        return view('finance.dashboard', compact(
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
}
