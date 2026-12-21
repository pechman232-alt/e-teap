@extends('layouts.admin')

@section('title', 'Finance Reports')
@section('page-title', 'Finance Reports')
@section('page-subtitle', 'Understand your income, expenses and savings.')

@section('content')
<div class="fr-page">
    <div class="fr-head">
        <div><h2>Reports & Analytics</h2><p>Review your financial performance over a selected period.</p></div>
        <div class="fr-actions">
            <a class="fr-btn fr-light" href="{{ route('admin.finance.reports.export', ['from'=>$from,'to'=>$to]) }}"><i data-lucide="file-spreadsheet"></i> Export Excel / CSV</a>
            <button class="fr-btn fr-dark" type="button" onclick="window.print()"><i data-lucide="printer"></i> Print / Save PDF</button>
        </div>
    </div>

    <form class="fr-filter" method="GET" action="{{ route('admin.finance.reports.index') }}">
        <div><label>Period</label><select name="period"><option value="today" @selected($period==='today')>Today</option><option value="week" @selected($period==='week')>This week</option><option value="month" @selected($period==='month')>This month</option><option value="year" @selected($period==='year')>This year</option></select></div>
        <div><label>From</label><input type="date" name="from" value="{{ request('from', $from) }}"></div>
        <div><label>To</label><input type="date" name="to" value="{{ request('to', $to) }}"></div>
        <button class="fr-btn fr-green" type="submit">Apply Filter</button>
    </form>

    <div class="fr-stats">
        <div class="fr-stat"><span>Total Income</span><strong class="positive">${{ number_format($income,2) }}</strong><small>USD equivalent</small></div>
        <div class="fr-stat"><span>Total Expenses</span><strong class="negative">${{ number_format($expenses,2) }}</strong><small>USD equivalent</small></div>
        <div class="fr-stat"><span>Net Savings</span><strong class="{{ $net >= 0 ? 'positive' : 'negative' }}">${{ number_format($net,2) }}</strong><small>Income minus expenses</small></div>
    </div>

    <div class="fr-grid">
        <section class="fr-card"><div class="fr-card-head"><div><h3>Income vs Expenses</h3><p>Monthly comparison within the selected period.</p></div></div><div class="fr-chart"><canvas id="reportChart"></canvas></div></section>
        <section class="fr-card"><div class="fr-card-head"><div><h3>Category breakdown</h3><p>Totals grouped by category and transaction type.</p></div></div>
            @forelse($categoryRows as $row)
                <div class="fr-category"><div><span class="fr-cat-dot {{ $row->type==='income'?'dot-income':'dot-expense' }}"></span><strong>{{ $row->category?->name ?? 'Uncategorized' }}</strong><small>{{ ucfirst($row->type) }} · {{ $row->transactions_count }} transactions</small></div><b class="{{ $row->type==='income'?'positive':'negative' }}">${{ number_format($row->total,2) }}</b></div>
            @empty <div class="fr-empty">No transactions found for this period.</div> @endforelse
        </section>
    </div>

    <section class="fr-card fr-table-card"><div class="fr-card-head"><div><h3>Transactions</h3><p>{{ \Carbon\Carbon::parse($from)->format('d M Y') }} – {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</p></div></div>
        <div class="fr-table-wrap"><table class="fr-table"><thead><tr><th>Date</th><th>Description</th><th>Category</th><th>Payment</th><th>Created By</th><th>Type</th><th class="text-end">USD Amount</th></tr></thead><tbody>
        @forelse($transactions as $transaction)<tr><td>{{ $transaction->transaction_date?->format('d M Y') }}</td><td>{{ $transaction->description ?: ucfirst($transaction->type) }}</td><td>{{ $transaction->category?->name ?? '—' }}</td><td>{{ $transaction->paymentMethod?->name ?? '—' }}</td><td>{{ $transaction->user?->name ?? 'Unknown' }}</td><td><span class="fr-pill {{ $transaction->type }}">{{ ucfirst($transaction->type) }}</span></td><td class="text-end fw-bold {{ $transaction->type==='income'?'positive':'negative' }}">{{ $transaction->type==='income'?'+':'−' }}${{ number_format($transaction->amount_usd_snapshot,2) }}</td></tr>
        @empty<tr><td colspan="7" class="fr-empty">No transactions in this date range.</td></tr>@endforelse
        </tbody></table></div><div class="fr-pagination">{{ $transactions->links() }}</div>
    </section>
</div>
@endsection

@push('styles')
<style>
.fr-page{max-width:1500px;margin:auto;color:#172033}.fr-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px}.fr-head h2{font-size:22px;font-weight:800;margin:0}.fr-head p,.fr-card-head p{font-size:11px;color:#94a3b8;margin:6px 0 0}.fr-actions{display:flex;gap:8px;flex-wrap:wrap}.fr-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;border:0;border-radius:9px;padding:11px 13px;font-size:10px;font-weight:700;text-decoration:none;cursor:pointer}.fr-btn svg{width:14px}.fr-light{background:#fff;border:1px solid #e5e9ee;color:#475569}.fr-dark{background:#172033;color:white}.fr-green{background:#16a34a;color:#fff}.fr-filter{display:flex;align-items:end;gap:12px;flex-wrap:wrap;padding:16px;background:#fff;border:1px solid #e9edf1;border-radius:14px;margin-bottom:16px}.fr-filter div{display:grid;gap:6px;min-width:140px}.fr-filter label{font-size:10px;font-weight:700;color:#64748b}.fr-filter input,.fr-filter select{height:39px;border:1px solid #e5e9ee;border-radius:8px;padding:0 10px;color:#334155;font-size:11px;background:#fff}.fr-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:16px}.fr-stat,.fr-card{background:#fff;border:1px solid #e9edf1;border-radius:14px;padding:19px}.fr-stat span,.fr-stat small{display:block;color:#94a3b8;font-size:10px}.fr-stat strong{display:block;font-size:25px;font-weight:800;margin:12px 0 5px}.positive{color:#16a34a!important}.negative{color:#dc2626!important}.fr-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:15px;margin-bottom:16px}.fr-card-head{display:flex;justify-content:space-between;margin-bottom:18px}.fr-card-head h3{font-size:14px;font-weight:800;margin:0}.fr-chart{height:260px;position:relative}.fr-category{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid #f1f5f9}.fr-category:last-child{border:0}.fr-category>div{display:grid;grid-template-columns:8px 1fr;column-gap:9px;align-items:center}.fr-category strong{font-size:11px}.fr-category small{grid-column:2;color:#94a3b8;font-size:9px;margin-top:3px}.fr-category b{font-size:11px;white-space:nowrap}.fr-cat-dot{width:8px;height:8px;border-radius:50%;grid-row:span 2}.dot-income{background:#16a34a}.dot-expense{background:#f87171}.fr-table-card{padding-bottom:10px}.fr-table-wrap{overflow-x:auto}.fr-table{width:100%;border-collapse:collapse;min-width:650px}.fr-table th{background:#fafbfc;color:#94a3b8;font-size:9px;letter-spacing:.5px;text-align:left;padding:12px}.fr-table td{padding:13px 12px;border-bottom:1px solid #f1f5f9;color:#64748b;font-size:10px}.fr-pill{padding:5px 8px;border-radius:6px;font-size:9px;font-weight:700}.fr-pill.income{background:#dcfce7;color:#15803d}.fr-pill.expense{background:#fee2e2;color:#dc2626}.fr-empty{text-align:center;color:#94a3b8;padding:25px;font-size:11px}.fr-pagination{padding:12px}.fr-pagination nav p{font-size:10px}@media(max-width:900px){.fr-grid{grid-template-columns:1fr}}@media(max-width:600px){.fr-head{align-items:flex-start;flex-direction:column}.fr-actions,.fr-actions .fr-btn{width:100%}.fr-stats{grid-template-columns:1fr}.fr-filter>*{width:100%}.fr-filter div{min-width:100%}}
@media print{.fr-actions,.fr-filter,.sidebar,.topbar,.fr-pagination{display:none!important}.fr-page{max-width:none}.fr-card,.fr-stat{break-inside:avoid;box-shadow:none}}
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const el=document.getElementById('reportChart');
 if(el && window.Chart){new Chart(el,{type:'bar',data:{labels:@json($labels),datasets:[{label:'Income',data:@json($incomeChart),backgroundColor:'#16a34a',borderRadius:5},{label:'Expenses',data:@json($expenseChart),backgroundColor:'#fca5a5',borderRadius:5}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'$'+Number(v).toLocaleString()}}}}});}
 if(window.lucide)window.lucide.createIcons();
});
</script>
@endpush
