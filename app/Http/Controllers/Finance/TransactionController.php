<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\FinanceCategory;
use App\Models\FinancePaymentMethod;
use App\Models\FinanceTransaction;
use App\Services\Finance\CurrencyService;
use App\Services\Finance\SharedFinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(
        Request $request,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $query = $shared->transactions()
            ->with(['category', 'paymentMethod', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('transaction_date', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('transaction_date', '<=', $request->input('to'));
        }

        $transactions = (clone $query)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalIncome = (clone $query)
            ->where('type', 'income')
            ->sum('amount_usd_snapshot');

        $totalExpenses = (clone $query)
            ->where('type', 'expense')
            ->sum('amount_usd_snapshot');

        return view('finance.transactions.index', compact(
            'transactions',
            'totalIncome',
            'totalExpenses'
        ));
    }

    public function create(SharedFinanceService $shared)
    {
        $shared->authorize();

        $ownerId = $shared->ownerId();

        $categories = FinanceCategory::query()
            ->where(function ($query) use ($ownerId) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $ownerId);
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $paymentMethods = FinancePaymentMethod::query()
            ->where('user_id', $ownerId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('finance.transactions.create', compact(
            'categories',
            'paymentMethods'
        ));
    }

    public function store(
        Request $request,
        CurrencyService $currencyService,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $user = $request->user();
        $ownerId = $shared->ownerId();

        $data = $this->validateTransaction($request, $ownerId);

        $category = FinanceCategory::query()
            ->where('user_id', $ownerId)
            ->findOrFail($data['category_id']);

        if ($category->type !== $data['type']) {
            throw ValidationException::withMessages([
                'category_id' => 'Please select a category matching the transaction type.',
            ]);
        }

        $rate = $currencyService->getRate('USD', 'KHR');

        $amountUsd = $currencyService->toUsd(
            (float) $data['amount'],
            $data['currency'],
            $rate
        );

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store("finance/{$user->id}/receipts", 'public');
        }

        DB::transaction(function () use (
            $user,
            $data,
            $rate,
            $amountUsd,
            $attachmentPath
        ) {
            FinanceTransaction::create([
                'user_id' => $user->id,
                'category_id' => $data['category_id'],
                'payment_method_id' => $data['payment_method_id'] ?? null,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'exchange_rate_snapshot' => $rate,
                'amount_usd_snapshot' => $amountUsd,
                'transaction_date' => $data['transaction_date'],
                'description' => $data['description'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'attachment_path' => $attachmentPath,
            ]);
        });

        return redirect()
            ->route('admin.finance.transactions.index')
            ->with('success', 'Transaction added successfully.');
    }

    public function edit(
        int $transaction,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $transaction = $shared->transactions()
            ->with(['category', 'paymentMethod'])
            ->findOrFail($transaction);

        $ownerId = $shared->ownerId();

        $categories = FinanceCategory::query()
            ->where(function ($query) use ($ownerId) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', $ownerId);
            })
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $paymentMethods = FinancePaymentMethod::query()
            ->where('user_id', $ownerId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('finance.transactions.edit', compact(
            'transaction',
            'categories',
            'paymentMethods'
        ));
    }

    public function update(
        Request $request,
        int $transaction,
        CurrencyService $currencyService,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $user = $request->user();
        $ownerId = $shared->ownerId();

        $transaction = $shared->transactions()
            ->findOrFail($transaction);

        $data = $this->validateTransaction($request, $ownerId);

        $category = FinanceCategory::query()
            ->where('user_id', $ownerId)
            ->findOrFail($data['category_id']);

        if ($category->type !== $data['type']) {
            throw ValidationException::withMessages([
                'category_id' => 'Please select a category matching the transaction type.',
            ]);
        }

        $rate = $currencyService->getRate('USD', 'KHR');

        $amountUsd = $currencyService->toUsd(
            (float) $data['amount'],
            $data['currency'],
            $rate
        );

        $oldAttachment = $transaction->attachment_path;
        $attachmentPath = $oldAttachment;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store("finance/{$transaction->user_id}/receipts", 'public');
        }

        DB::transaction(function () use (
            $transaction,
            $data,
            $rate,
            $amountUsd,
            $attachmentPath
        ) {
            $transaction->update([
                'category_id' => $data['category_id'],
                'payment_method_id' => $data['payment_method_id'] ?? null,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'exchange_rate_snapshot' => $rate,
                'amount_usd_snapshot' => $amountUsd,
                'transaction_date' => $data['transaction_date'],
                'description' => $data['description'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'attachment_path' => $attachmentPath,
            ]);
        });

        if ($request->hasFile('attachment') && $oldAttachment) {
            Storage::disk('public')->delete($oldAttachment);
        }

        return redirect()
            ->route('admin.finance.transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(
        int $transaction,
        SharedFinanceService $shared
    ) {
        $shared->authorize();

        $transaction = $shared->transactions()
            ->findOrFail($transaction);

        $attachmentPath = $transaction->attachment_path;

        $transaction->delete();

        if ($attachmentPath) {
            Storage::disk('public')->delete($attachmentPath);
        }

        return redirect()
            ->route('admin.finance.transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    private function validateTransaction(
        Request $request,
        int $ownerId
    ): array {
        return $request->validate([
            'type' => [
                'required',
                Rule::in(['income', 'expense']),
            ],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('finance_categories', 'id')
                    ->where(function ($query) use ($ownerId) {
                        $query->whereNull('user_id')
                            ->orWhere('user_id', $ownerId);
                    })
                    ->where('is_active', true),
            ],

            'payment_method_id' => [
                'nullable',
                'integer',
                Rule::exists('finance_payment_methods', 'id')
                    ->where('user_id', $ownerId)
                    ->where('is_active', true),
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999999',
            ],

            'currency' => [
                'required',
                Rule::in(['USD', 'KHR']),
            ],

            'transaction_date' => [
                'required',
                'date',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'reference_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);
    }
}
