<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Services\Finance\SharedFinanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $validated = $request->validate([
            'period' => [
                'nullable',
                Rule::in(['today', 'week', 'month', 'year']),
            ],
            'from' => [
                'nullable',
                'required_with:to',
                'date',
            ],
            'to' => [
                'nullable',
                'required_with:from',
                'date',
                'after_or_equal:from',
            ],
        ]);

        $period = $validated['period'] ?? 'month';
        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;

        if (!$from && !$to) {
            [$from, $to] = match ($period) {
                'today' => [
                    now()->toDateString(),
                    now()->toDateString()
                ],
                'week' => [
                    now()->startOfWeek()->toDateString(),
                    now()->endOfWeek()->toDateString()
                ],
                'year' => [
                    now()->startOfYear()->toDateString(),
                    now()->endOfYear()->toDateString()
                ],
                default => [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString()
                ],
            };
        }

        // Shared transactions from both admins.
        $query = $shared->transactions()
            ->whereBetween('transaction_date', [$from, $to]);

        $income = (clone $query)
            ->where('type', 'income')
            ->sum('amount_usd_snapshot');

        $expenses = (clone $query)
            ->where('type', 'expense')
            ->sum('amount_usd_snapshot');

        $net = $income - $expenses;

        // Shared category report.
        $categoryRows = (clone $query)
            ->selectRaw(
                'category_id, type, SUM(amount_usd_snapshot) as total, COUNT(*) as transactions_count'
            )
            ->with('category')
            ->groupBy('category_id', 'type')
            ->orderByDesc('total')
            ->get();

        // Shared monthly report chart.
        $monthlyRows = $shared->transactions()
            ->whereBetween('transaction_date', [$from, $to])
            ->selectRaw(
                "DATE_FORMAT(transaction_date, '%Y-%m') as month_key, type, SUM(amount_usd_snapshot) as total"
            )
            ->groupBy('month_key', 'type')
            ->orderBy('month_key')
            ->get();

        $labels = [];
        $incomeChart = [];
        $expenseChart = [];

        foreach ($monthlyRows->groupBy('month_key') as $month => $rows) {
            $labels[] = \Carbon\Carbon::createFromFormat(
                'Y-m',
                $month
            )->format('M Y');

            $incomeChart[] = (float) (
                $rows->firstWhere('type', 'income')->total ?? 0
            );

            $expenseChart[] = (float) (
                $rows->firstWhere('type', 'expense')->total ?? 0
            );
        }

        // Transactions from both admins.
        $transactions = (clone $query)
            ->with(['category', 'paymentMethod', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('finance.reports.index', compact(
            'period',
            'from',
            'to',
            'income',
            'expenses',
            'net',
            'categoryRows',
            'labels',
            'incomeChart',
            'expenseChart',
            'transactions'
        ));
    }

    public function export(
        Request $request,
        SharedFinanceService $shared
    ): StreamedResponse {
        $shared->authorize();

        $validated = $request->validate([
            'from' => [
                'required',
                'date',
            ],
            'to' => [
                'required',
                'date',
                'after_or_equal:from',
            ],
        ]);

        $rows = $shared->transactions()
            ->whereBetween(
                'transaction_date',
                [$validated['from'], $validated['to']]
            )
            ->with(['category', 'paymentMethod', 'user'])
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        $filename = 'finance-report-'
            . $validated['from']
            . '-to-'
            . $validated['to']
            . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM helps Excel display Khmer text correctly.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Date',
                'Type',
                'Category',
                'Description',
                'Payment Method',
                'Original Amount',
                'Currency',
                'USD Amount',
                'Reference'
            ]);

            foreach ($rows as $row) {
                fputcsv($out, [
                    optional($row->transaction_date)->format('Y-m-d'),
                    ucfirst($row->type),
                    $row->category?->name ?? 'Uncategorized',
                    $row->description,
                    $row->paymentMethod?->name,
                    $row->amount,
                    $row->currency,
                    $row->amount_usd_snapshot,
                    $row->reference_number,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8'
        ]);
    }
}
