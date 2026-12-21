@extends('layouts.admin')

@section('title', 'Finance Dashboard')
@section('page-title', 'Finance Overview')
@section('page-subtitle', 'A shared overview of income, expenses and savings for both administrators.')

@section('content')

@php
    $incomeTotal = (float) $monthlyIncome;
    $expenseTotal = (float) $monthlyExpenses;
    $monthlyActivity = $incomeTotal + $expenseTotal;

    $incomePercentage = $monthlyActivity > 0
        ? min(100, ($incomeTotal / $monthlyActivity) * 100)
        : 0;

    $expensePercentage = $monthlyActivity > 0
        ? min(100, ($expenseTotal / $monthlyActivity) * 100)
        : 0;
@endphp

<div class="finance-dashboard">

    {{-- PAGE INTRO --}}
    <div class="finance-intro">
        <div>
            <div class="finance-eyebrow">
                <span class="status-dot"></span>
                SHARED WEDDING FINANCE
            </div>
            <h2>Financial Overview</h2>
            <p>Track shared income, expenses and savings across both administrators.</p>
        </div>

        <div class="finance-intro-actions">
            <a href="{{ route('admin.finance.transactions.index') }}" class="finance-action-btn finance-action-secondary">
                <i data-lucide="list"></i>
                <span>All Transactions</span>
            </a>
            <a href="{{ route('admin.finance.transactions.create') }}" class="finance-action-btn finance-action-primary">
                <i data-lucide="plus"></i>
                <span>New Transaction</span>
            </a>
            <div class="finance-date">
                <span class="date-icon"><i data-lucide="calendar-days"></i></span>
                <div>
                    <small>Today</small>
                    <strong>{{ now()->format('d M Y') }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- SHARED OPENING BALANCE --}}
    @include('finance.partials.opening-balance-card')

    {{-- SUMMARY CARDS --}}
    <div class="finance-stats">

        {{-- BALANCE --}}
        <div class="stat-card stat-balance">
            <div class="stat-top">
                <div class="stat-label">Total Balance</div>
                <div class="stat-icon">
                    <i data-lucide="wallet"></i>
                </div>
            </div>

            <div class="stat-value">
                ${{ number_format($totalBalance, 2) }}
            </div>

            <div class="stat-footer">
                <span class="stat-footer-icon">↗</span>
                <span>All-time available balance</span>
            </div>

            <div class="balance-decoration decoration-one"></div>
            <div class="balance-decoration decoration-two"></div>
        </div>


        {{-- INCOME --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Total Income</div>
                <div class="stat-icon icon-income">
                    <i data-lucide="trending-up"></i>
                </div>
            </div>

            <div class="stat-value text-income">
                ${{ number_format($totalIncome, 2) }}
            </div>

            <div class="stat-footer">
                <span class="stat-indicator income-indicator"></span>
                <span>Total money received</span>
            </div>
        </div>


        {{-- EXPENSES --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Total Expenses</div>
                <div class="stat-icon icon-expense">
                    <i data-lucide="trending-down"></i>
                </div>
            </div>

            <div class="stat-value text-expense">
                ${{ number_format($totalExpenses, 2) }}
            </div>

            <div class="stat-footer">
                <span class="stat-indicator expense-indicator"></span>
                <span>Total money spent</span>
            </div>
        </div>


        {{-- MONTHLY SAVINGS --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-label">Monthly Savings</div>
                <div class="stat-icon icon-savings">
                    <i data-lucide="piggy-bank"></i>
                </div>
            </div>

            <div class="stat-value {{ $monthlySavings >= 0 ? 'text-income' : 'text-expense' }}">
                ${{ number_format($monthlySavings, 2) }}
            </div>

            <div class="stat-footer">
                <span class="stat-indicator savings-indicator"></span>
                <span>Current month net savings</span>
            </div>
        </div>

    </div>


    {{-- CHART AND MONTHLY SUMMARY --}}
    <div class="finance-grid">

        {{-- INCOME AND EXPENSE CHART --}}
        <section class="finance-panel chart-panel">

            <div class="panel-header">
                <div>
                    <h3>Income & Expenses</h3>
                    <p>Compare your financial activity over time.</p>
                </div>

                <div class="chart-period">
                    <i data-lucide="calendar-days"></i>
                    Last 6 months
                </div>
            </div>

            <div class="chart-legend">
                <span>
                    <i class="legend-dot legend-income"></i>
                    Income
                </span>

                <span>
                    <i class="legend-dot legend-expense"></i>
                    Expenses
                </span>
            </div>

            <div class="chart-wrapper">
                <canvas id="incomeExpenseChart"></canvas>
            </div>

        </section>


        {{-- MONTHLY SUMMARY --}}
        <section class="finance-panel monthly-panel">

            <div class="panel-header">
                <div>
                    <h3>Monthly Summary</h3>
                    <p>Your current month performance.</p>
                </div>

                <div class="monthly-icon">
                    <i data-lucide="calendar-check"></i>
                </div>
            </div>

            <div class="monthly-total">
                <span>Net Savings</span>

                <strong class="{{ $monthlySavings >= 0 ? 'text-income' : 'text-expense' }}">
                    {{ $monthlySavings >= 0 ? '+' : '-' }}${{ number_format(abs($monthlySavings), 2) }}
                </strong>
            </div>

            <div class="monthly-divider"></div>

            {{-- Income --}}
            <div class="monthly-item">

                <div class="monthly-item-heading">
                    <div class="monthly-item-label">
                        <span class="monthly-dot dot-income"></span>
                        <span>Income</span>
                    </div>

                    <strong>${{ number_format($monthlyIncome, 2) }}</strong>
                </div>

                <div class="monthly-progress">
                    <div class="progress-fill fill-income"
                         style="width: {{ $incomePercentage }}%">
                    </div>
                </div>

            </div>


            {{-- Expenses --}}
            <div class="monthly-item">

                <div class="monthly-item-heading">
                    <div class="monthly-item-label">
                        <span class="monthly-dot dot-expense"></span>
                        <span>Expenses</span>
                    </div>

                    <strong>${{ number_format($monthlyExpenses, 2) }}</strong>
                </div>

                <div class="monthly-progress">
                    <div class="progress-fill fill-expense"
                         style="width: {{ $expensePercentage }}%">
                    </div>
                </div>

            </div>


            <div class="monthly-note">
                <i data-lucide="info"></i>
                <span>
                    Savings are calculated as monthly income minus monthly expenses.
                </span>
            </div>

        </section>

    </div>


    {{-- RECENT TRANSACTIONS --}}
    <section class="finance-panel transactions-panel">

        <div class="panel-header transaction-header">

            <div>
                <h3>Recent Transactions</h3>
                <p>Keep track of your latest financial activities.</p>
            </div>

            <div class="transaction-count">
                {{ $recentTransactions->count() }} shown
            </div>

        </div>


        @if($recentTransactions->isEmpty())

            <div class="empty-state">

                <div class="empty-state-icon">
                    <i data-lucide="receipt-text"></i>
                </div>

                <h4>No transactions yet</h4>

                <p>
                    Your income and expenses will appear here once you add transactions.
                </p>

            </div>

        @else

            <div class="transaction-table-wrapper">

                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>TRANSACTION</th>
                            <th>CATEGORY</th>
                            <th>DATE</th>
                            <th>PAYMENT METHOD</th>
                            <th>RECORDED BY</th>
                            <th class="amount-column">AMOUNT</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($recentTransactions as $transaction)

                            <tr>

                                {{-- Transaction --}}
                                <td>
                                    <div class="transaction-info">

                                        <div class="transaction-avatar {{ $transaction->type === 'income' ? 'avatar-income' : 'avatar-expense' }}">

                                            @if($transaction->type === 'income')
                                                <i data-lucide="arrow-down-left"></i>
                                            @else
                                                <i data-lucide="arrow-up-right"></i>
                                            @endif

                                        </div>

                                        <div class="transaction-description">

                                            <strong>
                                                {{ $transaction->description ?: ucfirst($transaction->type) }}
                                            </strong>

                                            <small>
                                                {{ ucfirst($transaction->type) }}
                                            </small>

                                        </div>

                                    </div>
                                </td>


                                {{-- Category --}}
                                <td>
                                    <span class="category-name">
                                        {{ $transaction->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>


                                {{-- Date --}}
                                <td>
                                    <span class="transaction-date">
                                        {{ $transaction->transaction_date?->format('d M Y') ?? '—' }}
                                    </span>
                                </td>


                                {{-- Payment Method --}}
                                <td>
                                    <span class="payment-method">
                                        {{ $transaction->paymentMethod?->name ?? '—' }}
                                    </span>
                                </td>


                                {{-- Recorded By --}}
                                <td>
                                    <span class="payment-method">
                                        {{ $transaction->user?->name ?? 'Unknown' }}
                                    </span>
                                </td>

                                {{-- Amount --}}
                                <td class="amount-column">

                                    <strong class="transaction-amount {{ $transaction->type === 'income' ? 'text-income' : 'text-expense' }}">

                                        {{ $transaction->type === 'income' ? '+' : '-' }}
                                        {{ $transaction->currency }}
                                        {{ number_format((float) $transaction->amount, 2) }}

                                    </strong>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>


    {{-- FOOTER --}}
    <div class="finance-footer">
        <span>Shared Finance Tracker</span>
        <span>Shared Wedding Financial Management</span>
    </div>

</div>

@endsection


@push('styles')

<style>

.finance-dashboard {
    --finance-green: #16a34a;
    --finance-green-dark: #15803d;
    --finance-green-light: #dcfce7;
    --finance-red: #dc2626;
    --finance-red-light: #fee2e2;
    --finance-text: #1e293b;
    --finance-muted: #94a3b8;
    --finance-border: #edf0f2;

    color: var(--finance-text);
    width: 100%;
}


/* INTRO */

.finance-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.finance-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--finance-green-dark);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 9px;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--finance-green);
}

.finance-intro h2 {
    margin: 0;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -.8px;
    color: #172033;
}

.finance-intro p {
    margin: 7px 0 0;
    color: #8993a3;
    font-size: 12px;
}

.finance-intro-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 9px;
}

.finance-action-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 13px;
    border: 1px solid transparent;
    border-radius: 11px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
}

.finance-action-btn:hover {
    transform: translateY(-2px);
}

.finance-action-btn svg {
    width: 15px;
    height: 15px;
}

.finance-action-primary {
    color: #fff;
    background: #16a34a;
    box-shadow: 0 5px 12px rgba(22, 163, 74, .16);
}

.finance-action-primary:hover {
    color: #fff;
    background: #15803d;
}

.finance-action-secondary {
    color: #475569;
    background: #fff;
    border-color: #e8edf0;
}

.finance-action-secondary:hover {
    color: #15803d;
    background: #f0fdf4;
    border-color: #bbf7d0;
}

.finance-date {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 15px;
    border: 1px solid var(--finance-border);
    background: white;
    border-radius: 12px;
}

.date-icon {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #f0fdf4;
    color: var(--finance-green);
    font-size: 17px;
}

.finance-date small {
    display: block;
    color: var(--finance-muted);
    font-size: 10px;
    margin-bottom: 3px;
}

.finance-date strong {
    display: block;
    color: #334155;
    font-size: 11px;
}


/* SUMMARY CARDS */

.finance-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    min-width: 0;
    padding: 21px;
    background: white;
    border: 1px solid var(--finance-border);
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    transition: transform .2s ease, box-shadow .2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(15, 23, 42, .055);
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.stat-label {
    font-size: 12px;
    font-weight: 600;
    color: #778397;
}

.stat-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    flex-shrink: 0;
}

.stat-icon svg {
    width: 19px;
    height: 19px;
}

.icon-income {
    color: #16a34a;
    background: #dcfce7;
}

.icon-expense {
    color: #dc2626;
    background: #fee2e2;
}

.icon-savings {
    color: #6366f1;
    background: #eef2ff;
}

.stat-value {
    position: relative;
    z-index: 1;
    margin-top: 22px;
    font-size: clamp(21px, 2vw, 27px);
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -1px;
    overflow-wrap: anywhere;
}

.text-income {
    color: #16a34a !important;
}

.text-expense {
    color: #dc2626 !important;
}

.stat-footer {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 13px;
    color: #94a3b8;
    font-size: 10px;
}

.stat-indicator {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}

.income-indicator {
    background: #16a34a;
}

.expense-indicator {
    background: #ef4444;
}

.savings-indicator {
    background: #6366f1;
}


/* BALANCE CARD */

.stat-balance {
    background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
    border-color: transparent;
    color: white;
}

.stat-balance .stat-label {
    color: rgba(255,255,255,.8);
}

.stat-balance .stat-icon {
    color: white;
    background: rgba(255,255,255,.16);
}

.stat-balance .stat-footer {
    color: rgba(255,255,255,.75);
}

.stat-balance .stat-value {
    color: white;
}

.stat-footer-icon {
    display: inline-grid;
    place-items: center;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: rgba(255,255,255,.18);
    color: white;
}

.balance-decoration {
    position: absolute;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 50%;
    pointer-events: none;
}

.decoration-one {
    width: 130px;
    height: 130px;
    right: -65px;
    bottom: -75px;
}

.decoration-two {
    width: 95px;
    height: 95px;
    right: -45px;
    bottom: -55px;
}


/* MAIN GRID */

.finance-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(280px, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}


/* PANELS */

.finance-panel {
    min-width: 0;
    padding: 22px;
    background: white;
    border: 1px solid var(--finance-border);
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.panel-header h3 {
    margin: 0;
    color: #1e293b;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -.3px;
}

.panel-header p {
    margin: 6px 0 0;
    color: #94a3b8;
    font-size: 11px;
}


/* CHART */

.chart-period {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 8px 11px;
    border-radius: 9px;
    background: #f8fafc;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.chart-period svg {
    width: 14px;
    height: 14px;
}

.chart-legend {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-top: 23px;
    margin-bottom: 10px;
}

.chart-legend span {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.legend-income {
    background: #16a34a;
}

.legend-expense {
    background: #f87171;
}

.chart-wrapper {
    position: relative;
    width: 100%;
    height: 250px;
}


/* MONTHLY SUMMARY */

.monthly-icon {
    width: 37px;
    height: 37px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    background: #f0fdf4;
    color: #16a34a;
}

.monthly-icon svg {
    width: 18px;
    height: 18px;
}

.monthly-total {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 27px;
}

.monthly-total span {
    font-size: 11px;
    color: #94a3b8;
}

.monthly-total strong {
    font-size: 29px;
    letter-spacing: -1px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.monthly-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 23px 0;
}

.monthly-item {
    margin-bottom: 21px;
}

.monthly-item-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 11px;
}

.monthly-item-heading strong {
    font-size: 12px;
    color: #334155;
}

.monthly-item-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 11px;
}

.monthly-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.dot-income {
    background: #16a34a;
}

.dot-expense {
    background: #f87171;
}

.monthly-progress {
    height: 7px;
    overflow: hidden;
    border-radius: 20px;
    background: #f1f5f9;
}

.progress-fill {
    height: 100%;
    border-radius: 20px;
    transition: width .4s ease;
}

.fill-income {
    background: #16a34a;
}

.fill-expense {
    background: #f87171;
}

.monthly-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-top: 25px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 10px;
    color: #8490a1;
    font-size: 10px;
    line-height: 1.6;
}

.monthly-note svg {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
    margin-top: 1px;
}


/* TRANSACTIONS */

.transactions-panel {
    padding: 22px 0 0;
    overflow: hidden;
}

.transaction-header {
    padding: 0 22px 20px;
}

.transaction-count {
    padding: 7px 11px;
    border-radius: 8px;
    background: #f8fafc;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.transaction-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.transaction-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 820px;
}

.transaction-table thead {
    background: #fafbfc;
}

.transaction-table th {
    padding: 13px 18px;
    border-top: 1px solid #f1f5f9;
    border-bottom: 1px solid #f1f5f9;
    color: #94a3b8;
    text-align: left;
    white-space: nowrap;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .7px;
}

.transaction-table td {
    padding: 15px 18px;
    border-bottom: 1px solid #f1f5f9;
    color: #64748b;
    font-size: 11px;
    white-space: nowrap;
}

.transaction-table tbody tr:last-child td {
    border-bottom: none;
}

.transaction-table tbody tr {
    transition: background .15s ease;
}

.transaction-table tbody tr:hover {
    background: #fafdfb;
}

.amount-column {
    text-align: right !important;
}

.transaction-info {
    display: flex;
    align-items: center;
    gap: 11px;
}

.transaction-avatar {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
}

.transaction-avatar svg {
    width: 17px;
    height: 17px;
}

.avatar-income {
    color: #16a34a;
    background: #dcfce7;
}

.avatar-expense {
    color: #dc2626;
    background: #fee2e2;
}

.transaction-description strong {
    display: block;
    max-width: 180px;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
}

.transaction-description small {
    display: block;
    margin-top: 4px;
    color: #a0aaba;
    font-size: 9px;
}

.category-name {
    display: inline-block;
    padding: 6px 9px;
    background: #f8fafc;
    border-radius: 7px;
    color: #64748b;
    font-size: 10px;
}

.transaction-date,
.payment-method {
    color: #64748b;
    font-size: 10px;
}

.transaction-amount {
    font-size: 12px;
    font-weight: 800;
}


/* EMPTY STATE */

.empty-state {
    text-align: center;
    padding: 55px 20px;
    border-top: 1px solid #f1f5f9;
}

.empty-state-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    margin: 0 auto 16px;
    border-radius: 16px;
    background: #f0fdf4;
    color: #16a34a;
}

.empty-state-icon svg {
    width: 25px;
    height: 25px;
}

.empty-state h4 {
    margin: 0;
    color: #334155;
    font-size: 14px;
    font-weight: 700;
}

.empty-state p {
    margin: 8px 0 0;
    color: #94a3b8;
    font-size: 11px;
}


/* FOOTER */

.finance-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 20px;
    padding: 0 3px;
    color: #a0aaba;
    font-size: 10px;
}


/* RESPONSIVE */

@media (max-width: 1200px) {

    .finance-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .finance-grid {
        grid-template-columns: minmax(0, 1.4fr) minmax(260px, 1fr);
    }

}

@media (max-width: 900px) {

    .finance-grid {
        grid-template-columns: 1fr;
    }

    .chart-wrapper {
        height: 260px;
    }

}

@media (max-width: 600px) {

    .finance-intro {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .finance-intro h2 {
        font-size: 20px;
    }

    .finance-intro-actions {
        width: 100%;
        justify-content: flex-start;
    }

    .finance-date {
        width: 100%;
    }

    .finance-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
        border-radius: 13px;
    }

    .stat-label {
        font-size: 10px;
    }

    .stat-icon {
        width: 32px;
        height: 32px;
    }

    .stat-icon svg {
        width: 16px;
        height: 16px;
    }

    .stat-value {
        font-size: clamp(17px, 4vw, 22px);
        margin-top: 17px;
        letter-spacing: -.7px;
    }

    .stat-footer {
        font-size: 9px;
        line-height: 1.5;
    }

    .finance-panel {
        padding: 17px;
        border-radius: 13px;
    }

    .transactions-panel {
        padding: 17px 0 0;
    }

    .transaction-header {
        padding: 0 17px 17px;
    }

    .panel-header h3 {
        font-size: 14px;
    }

    .chart-wrapper {
        height: 220px;
    }

    .chart-period {
        font-size: 9px;
    }

    .transaction-count {
        font-size: 9px;
    }

    .finance-footer {
        flex-wrap: wrap;
        font-size: 9px;
    }

}

@media (max-width: 380px) {

    .finance-stats {
        grid-template-columns: 1fr;
    }

    .stat-value {
        font-size: 24px;
    }

}

</style>

@endpush


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('incomeExpenseChart');

    if (canvas && typeof Chart !== 'undefined') {

        const labels = @json($chartLabels);
        const incomeData = @json($chartIncome);
        const expenseData = @json($chartExpenses);

        if (canvas._financeChart) {
            canvas._financeChart.destroy();
        }

        canvas._financeChart = new Chart(canvas, {

            type: 'bar',

            data: {

                labels: labels,

                datasets: [

                    {
                        label: 'Income',
                        data: incomeData,
                        backgroundColor: '#16a34a',
                        hoverBackgroundColor: '#15803d',
                        borderRadius: 5,
                        borderSkipped: false,
                        maxBarThickness: 26,
                        categoryPercentage: 0.65,
                        barPercentage: 0.85
                    },

                    {
                        label: 'Expenses',
                        data: expenseData,
                        backgroundColor: '#fca5a5',
                        hoverBackgroundColor: '#ef4444',
                        borderRadius: 5,
                        borderSkipped: false,
                        maxBarThickness: 26,
                        categoryPercentage: 0.65,
                        barPercentage: 0.85
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        backgroundColor: '#172033',

                        padding: 12,

                        cornerRadius: 9,

                        titleFont: {
                            size: 11,
                            weight: '600'
                        },

                        bodyFont: {
                            size: 11
                        },

                        callbacks: {

                            label: function(context) {

                                return context.dataset.label + ': $' +
                                    Number(context.raw).toLocaleString(
                                        'en-US',
                                        {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }
                                    );

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {
                            display: false,
                            drawBorder: false
                        },

                        border: {
                            display: false
                        },

                        ticks: {
                            color: '#94a3b8',
                            font: {
                                size: 10
                            }
                        }

                    },

                    y: {

                        beginAtZero: true,

                        border: {
                            display: false,
                            dash: [3, 4]
                        },

                        grid: {
                            color: '#f1f5f9',
                            drawTicks: false
                        },

                        ticks: {

                            color: '#94a3b8',

                            padding: 10,

                            font: {
                                size: 10
                            },

                            callback: function(value) {

                                return '$' + Number(value).toLocaleString();

                            }

                        }

                    }

                }

            }

        });

    }

    // Initialize Lucide icons safely, whether the library is already loaded or loads later.
    function initializeFinanceIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    initializeFinanceIcons();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeFinanceIcons, { once: true });
    } else {
        initializeFinanceIcons();
    }

    window.addEventListener('load', initializeFinanceIcons, { once: true });

});

</script>

@endpush
