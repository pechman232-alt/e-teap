
@extends('layouts.admin')

@section('title', 'Transactions')
@section('page-title', 'Transactions')
@section('page-subtitle', 'Manage and review your income and expenses.')

@section('content')

<div class="transaction-page">

    <div class="transaction-page-header">
        <div>
            <h2>All Transactions</h2>
            <p>Review your financial activities and keep everything organized.</p>
        </div>

        <a href="{{ route('admin.finance.transactions.create') }}" class="finance-primary-btn">
            <i data-lucide="plus"></i>
            Add Transaction
        </a>
    </div>

    <div class="transaction-summary">

        <div class="summary-card">
            <span>Total Income</span>
            <strong class="text-success">
                ${{ number_format($totalIncome, 2) }}
            </strong>
            <small>Based on current filters</small>
        </div>

        <div class="summary-card">
            <span>Total Expenses</span>
            <strong class="text-danger">
                ${{ number_format($totalExpenses, 2) }}
            </strong>
            <small>Based on current filters</small>
        </div>

        <div class="summary-card">
            <span>Net Amount</span>
            <strong class="{{ ($totalIncome - $totalExpenses) >= 0 ? 'text-success' : 'text-danger' }}">
                ${{ number_format($totalIncome - $totalExpenses, 2) }}
            </strong>
            <small>Income minus expenses</small>
        </div>

    </div>

    <div class="transaction-panel">

        <form method="GET" action="{{ route('admin.finance.transactions.index') }}" class="filter-form">

            <div class="filter-search">
                <i data-lucide="search"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search transactions..."
                >
            </div>

            <select name="type" class="filter-select">
                <option value="">All Types</option>
                <option value="income" @selected(request('type') === 'income')>Income</option>
                <option value="expense" @selected(request('type') === 'expense')>Expense</option>
            </select>

            <input type="date" name="from" class="filter-date"
                   value="{{ request('from') }}" aria-label="From date">

            <input type="date" name="to" class="filter-date"
                   value="{{ request('to') }}" aria-label="To date">

            <button type="submit" class="filter-button">
                <i data-lucide="filter"></i>
                Filter
            </button>

            <a href="{{ route('admin.finance.transactions.index') }}" class="reset-button">
                Reset
            </a>

        </form>

        <div class="transaction-table-wrap">

            <table class="transaction-list-table">

                <thead>
                    <tr>
                        <th>TRANSACTION</th>
                        <th>TYPE</th>
                        <th>CATEGORY</th>
                        <th>DATE</th>
                        <th>PAYMENT METHOD</th>
                        <th>CREATED BY</th>
                        <th class="text-end">AMOUNT</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        <tr>

                            <td>
                                <div class="list-transaction">
                                    <div class="list-transaction-icon {{ $transaction->type === 'income' ? 'list-income' : 'list-expense' }}">
                                        <i data-lucide="{{ $transaction->type === 'income' ? 'arrow-down-left' : 'arrow-up-right' }}"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $transaction->description ?: ucfirst($transaction->type) }}</strong>
                                        <small>
                                            {{ $transaction->reference_number ?: 'No reference' }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="type-badge {{ $transaction->type === 'income' ? 'type-income' : 'type-expense' }}">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>

                            <td>{{ $transaction->category?->name ?? 'Uncategorized' }}</td>

                            <td>
                                {{ $transaction->transaction_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>{{ $transaction->paymentMethod?->name ?? '—' }}</td>

                            <td>
                                {{ $transaction->user?->name ?? 'Unknown' }}
                            </td>

                            <td class="text-end">
                                <strong class="{{ $transaction->type === 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}
                                    {{ $transaction->currency }}
                                    {{ number_format((float) $transaction->amount, 2) }}
                                </strong>
                            </td>

                            <td class="text-center">
                                <div class="action-buttons">

                                    <a href="{{ route('admin.finance.transactions.edit', $transaction) }}"
   class="action-btn edit-btn"
   title="Edit transaction"
   aria-label="Edit transaction">

    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
    </svg>
</a>

                                    <form method="POST"
                                          action="{{ route('admin.finance.transactions.destroy', $transaction) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this transaction?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
        class="action-btn delete-btn"
        title="Delete transaction"
        aria-label="Delete transaction">

    <svg viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M3 6h18"/>
        <path d="M8 6V4h8v2"/>
        <path d="m19 6-1 14H6L5 6"/>
        <path d="M10 11v5M14 11v5"/>
    </svg>
</button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="transaction-empty">
                                    <i data-lucide="receipt-text"></i>
                                    <h4>No transactions found</h4>
                                    <p>Add your first income or expense to get started.</p>
                                    <a href="{{ route('admin.finance.transactions.create') }}"
                                       class="finance-primary-btn">
                                        <i data-lucide="plus"></i>
                                        Add Transaction
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

       @if($transactions->hasPages())
    <div class="pagination-wrap">
        <div class="custom-pagination">
            <div class="pagination-info">
                Showing {{ $transactions->firstItem() }}
                to {{ $transactions->lastItem() }}
                of {{ $transactions->total() }} transactions
            </div>

            <div class="pagination-actions">
                @if($transactions->onFirstPage())
                    <span class="page-btn disabled">← Previous</span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}"
                       class="page-btn">← Previous</a>
                @endif

                @foreach($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                    @if($page == $transactions->currentPage())
                        <span class="page-number active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-number">{{ $page }}</a>
                    @endif
                @endforeach

                @if($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}"
                       class="page-btn">Next →</a>
                @else
                    <span class="page-btn disabled">Next →</span>
                @endif
            </div>
        </div>
    </div>
@endif

    </div>

</div>

@endsection

@push('styles')
<style>
.transaction-page { color:#1e293b; }
.transaction-page-header {
    display:flex;justify-content:space-between;align-items:center;
    gap:15px;margin-bottom:22px;
}
.transaction-page-header h2 {
    font-size:21px;font-weight:800;margin:0;
}
.transaction-page-header p {
    color:#94a3b8;font-size:12px;margin:6px 0 0;
}
.finance-primary-btn {
    display:inline-flex;align-items:center;justify-content:center;gap:8px;
    background:#16a34a;color:#fff;border:0;border-radius:10px;
    padding:11px 16px;font-size:12px;font-weight:700;
    text-decoration:none;transition:.2s;
}
.finance-primary-btn:hover {
    background:#15803d;color:#fff;transform:translateY(-1px);
}
.finance-primary-btn svg {width:16px;height:16px;}
.transaction-summary {
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));
    gap:14px;margin-bottom:18px;
}
.summary-card {
    padding:19px;background:#fff;border:1px solid #edf0f2;
    border-radius:14px;
}
.summary-card span,.summary-card small {display:block;color:#94a3b8;font-size:11px;}
.summary-card strong {
    display:block;font-size:24px;font-weight:800;margin:10px 0 5px;
}
.transaction-panel {
    background:#fff;border:1px solid #edf0f2;border-radius:15px;
    overflow:hidden;
}
.filter-form {
    display:flex;align-items:center;gap:9px;flex-wrap:wrap;
    padding:17px;border-bottom:1px solid #edf0f2;
}
.filter-search {
    display:flex;align-items:center;gap:8px;flex:1;min-width:190px;
    border:1px solid #e2e8f0;border-radius:9px;padding:0 11px;height:39px;
}
.filter-search svg {width:15px;height:15px;color:#94a3b8;flex-shrink:0;}
.filter-search input {width:100%;border:0;outline:0;font-size:11px;min-width:0;}
.filter-select,.filter-date {
    height:39px;border:1px solid #e2e8f0;border-radius:9px;
    padding:0 9px;color:#64748b;font-size:11px;background:#fff;
}
.filter-button,.reset-button {
    display:inline-flex;align-items:center;justify-content:center;gap:6px;
    height:39px;padding:0 12px;border-radius:9px;font-size:11px;
    font-weight:700;text-decoration:none;
}
.filter-button {border:0;background:#16a34a;color:#fff;}
.filter-button svg {width:14px;height:14px;}
.reset-button {border:1px solid #e2e8f0;color:#64748b;}
.transaction-table-wrap {overflow-x:auto;}
.transaction-list-table {width:100%;min-width:900px;border-collapse:collapse;}
.transaction-list-table th {
    padding:14px 15px;background:#fafbfc;color:#94a3b8;
    font-size:9px;letter-spacing:.6px;text-align:left;
    border-bottom:1px solid #edf0f2;white-space:nowrap;
}
.transaction-list-table td {
    padding:14px 15px;border-bottom:1px solid #f1f5f9;
    color:#64748b;font-size:11px;white-space:nowrap;
}
.transaction-list-table tbody tr:last-child td {border-bottom:0;}
.list-transaction {display:flex;align-items:center;gap:10px;}
.list-transaction-icon {
    width:35px;height:35px;border-radius:10px;display:grid;place-items:center;
}
.list-transaction-icon svg {width:17px;height:17px;}
.list-income {background:#dcfce7;color:#16a34a;}
.list-expense {background:#fee2e2;color:#dc2626;}
.list-transaction strong {display:block;color:#334155;font-size:11px;}
.list-transaction small {display:block;color:#94a3b8;font-size:9px;margin-top:4px;}
.type-badge {
    padding:5px 9px;border-radius:7px;font-size:10px;font-weight:700;
}
.type-income {background:#f0fdf4;color:#16a34a;}
.type-expense {background:#fef2f2;color:#dc2626;}
/* TRANSACTION ACTION BUTTONS */
.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.action-buttons form {
    margin: 0;
}

.action-btn {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    border: 1px solid transparent;
    cursor: pointer;
    text-decoration: none;
    transition: color .2s ease, background .2s ease,
                border-color .2s ease, transform .2s ease,
                box-shadow .2s ease;
}

.action-btn svg {
    width: 16px;
    height: 16px;
    display: block;
    flex-shrink: 0;
}

/* Blue edit action */
.edit-btn {
    color: #2563eb;
    background: #eff6ff;
    border-color: #dbeafe;
}

.edit-btn:hover {
    color: #fff;
    background: #2563eb;
    border-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, .18);
}

/* Red delete action */
.delete-btn {
    color: #dc2626;
    background: #fef2f2;
    border-color: #fee2e2;
}

.delete-btn:hover {
    color: #fff;
    background: #dc2626;
    border-color: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(220, 38, 38, .18);
}

.action-btn:focus-visible {
    outline: 3px solid rgba(148, 163, 184, .35);
    outline-offset: 2px;
}

.action-btn:active {
    transform: scale(.96);
}
.transaction-empty {padding:45px 15px;text-align:center;}
.transaction-empty > svg {width:30px;height:30px;color:#94a3b8;}
.transaction-empty h4 {font-size:14px;margin:12px 0 5px;}
.transaction-empty p {font-size:11px;color:#94a3b8;margin-bottom:17px;}
.pagination-wrap {padding:16px;}
.pagination-wrap nav {display:flex;justify-content:center;}
@media(max-width:700px) {
    .transaction-page-header {align-items:flex-start;flex-direction:column;}
    .transaction-summary {grid-template-columns:1fr;}
    .filter-form {align-items:stretch;}
    .filter-search {flex-basis:100%;}
    .filter-select,.filter-date {flex:1;min-width:0;}
}
.pagination-wrap {
    padding: 18px 20px !important;
    border-top: 1px solid #f1f5f9;
}

.custom-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

.pagination-info {
    color: #64748b;
    font-size: 12px;
}

.pagination-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
}

.page-btn,
.page-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #fff;
    color: #475569;
    font-size: 12px;
    text-decoration: none;
    white-space: nowrap;
}

.page-number.active {
    background: #636B2F;
    border-color: #636B2F;
    color: #fff;
}

.page-btn:hover,
.page-number:hover {
    background: #f1f0e7;
    color: #3F4328;
}

.page-btn.disabled {
    opacity: .4;
    cursor: not-allowed;
}

@media(max-width:600px) {
    .custom-pagination {
        flex-direction: column;
        align-items: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) window.lucide.createIcons();
});
</script>
@endpush
