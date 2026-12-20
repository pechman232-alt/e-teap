@extends('layouts.admin')
@section('title','Exchange Rate Settings')
@section('page-title','Exchange Rate Settings')
@section('page-subtitle','Manage the USD to KHR conversion rate used for new transactions.')
@section('content')
<div class="fx-page">
    @if(session('success'))<div class="fx-alert">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="fx-alert error">{{ $errors->first() }}</div>@endif
    <div class="fx-grid">
        <section class="fx-card fx-current">
            <div class="fx-label">CURRENT APPLICABLE RATE</div>
            @php($latest = $rates->first())
            <div class="fx-rate">{{ $latest ? number_format((float)$latest->rate,2) : 'Not set' }} <small>KHR</small></div>
            <p>1 USD equals {{ $latest ? number_format((float)$latest->rate,2) : '—' }} KHR</p>
            @if($latest)<span class="fx-date">Effective {{ $latest->effective_date->format('d M Y') }}</span>@endif
        </section>
        <section class="fx-card">
            <h3>Add exchange rate</h3>
            <p class="fx-sub">The rate is saved with an effective date. Existing transactions keep their original conversion snapshot.</p>
            <form method="POST" action="{{ route('admin.finance.exchange-rates.store') }}" class="fx-form">@csrf
                <div><label>Base currency</label><input value="USD — US Dollar" disabled></div>
                <div><label>Target currency</label><input value="KHR — Cambodian Riel" disabled></div>
                <div><label>Rate (KHR for 1 USD) *</label><input type="number" name="rate" min="0.0001" step="0.0001" value="{{ old('rate', $latest->rate ?? 4100) }}" required></div>
                <div><label>Effective date *</label><input type="date" name="effective_date" value="{{ old('effective_date', now()->toDateString()) }}" required></div>
                <button class="fx-btn" type="submit">Save Exchange Rate</button>
            </form>
        </section>
    </div>
    <section class="fx-card fx-history">
        <div class="fx-history-head"><div><h3>Exchange rate history</h3><p>Previous rates remain available for audit purposes.</p></div><span>{{ $rates->count() }} records</span></div>
        <div class="fx-table-wrap"><table><thead><tr><th>Effective date</th><th>Base</th><th>Target</th><th class="text-end">Rate</th><th>Status</th></tr></thead><tbody>
        @forelse($rates as $rate)<tr><td>{{ $rate->effective_date->format('d M Y') }}</td><td>{{ $rate->base_currency }}</td><td>{{ $rate->target_currency }}</td><td class="text-end fw-bold">{{ number_format((float)$rate->rate,4) }}</td><td>@if($loop->first)<span class="fx-active">Latest</span>@else<span class="fx-old">History</span>@endif</td></tr>
        @empty<tr><td colspan="5" class="fx-empty">No exchange rate saved yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <div class="fx-note"><i data-lucide="info"></i><span>Important: this setting affects new transactions only. Past transactions retain the exchange rate snapshot recorded when they were saved.</span></div>
</div>
@endsection
@push('styles')
<style>
.fx-page{max-width:1200px;margin:auto}.fx-grid{display:grid;grid-template-columns:.85fr 1.5fr;gap:15px}.fx-card{padding:21px;background:#fff;border:1px solid #e9edf1;border-radius:15px}.fx-current{background:linear-gradient(145deg,#14532d,#16a34a);color:#fff;border:0}.fx-label{font-size:9px;letter-spacing:1.1px;font-weight:800;color:rgba(255,255,255,.7)}.fx-rate{font-size:35px;font-weight:800;letter-spacing:-1px;margin-top:23px}.fx-rate small{font-size:13px;letter-spacing:0}.fx-current p{font-size:11px;color:rgba(255,255,255,.8)}.fx-date{display:inline-block;margin-top:18px;padding:7px 10px;border-radius:7px;background:rgba(255,255,255,.14);font-size:9px}.fx-card h3{margin:0;font-size:14px;font-weight:800;color:#263244}.fx-sub,.fx-history-head p{margin:6px 0 17px;color:#94a3b8;font-size:10px;line-height:1.6}.fx-form{display:grid;grid-template-columns:1fr 1fr;gap:12px}.fx-form div{display:grid;gap:6px}.fx-form label{font-size:10px;color:#64748b;font-weight:700}.fx-form input{height:40px;width:100%;min-width:0;padding:0 10px;border:1px solid #e5e9ee;border-radius:8px;font-size:11px;color:#334155}.fx-form input:disabled{background:#f8fafc;color:#94a3b8}.fx-btn{grid-column:1/-1;height:41px;border:0;border-radius:8px;background:#16a34a;color:#fff;font-size:10px;font-weight:700}.fx-history{margin-top:15px}.fx-history-head{display:flex;justify-content:space-between;gap:10px}.fx-history-head span{font-size:9px;color:#64748b}.fx-table-wrap{overflow-x:auto} .fx-history table{width:100%;border-collapse:collapse;min-width:500px}.fx-history th{padding:12px;background:#fafbfc;color:#94a3b8;font-size:9px;text-align:left}.fx-history td{padding:13px 12px;border-bottom:1px solid #f1f5f9;color:#64748b;font-size:10px}.fx-active,.fx-old{padding:5px 8px;border-radius:6px;font-size:9px}.fx-active{background:#dcfce7;color:#15803d}.fx-old{background:#f1f5f9;color:#64748b}.fx-empty{text-align:center!important;padding:25px!important}.fx-note{display:flex;gap:9px;margin-top:14px;padding:13px;border-radius:10px;background:#f0fdf4;color:#64816e;font-size:10px;line-height:1.6}.fx-note svg{width:16px;flex-shrink:0;color:#16a34a}.fx-alert{padding:11px 14px;margin-bottom:12px;border-radius:9px;background:#f0fdf4;color:#15803d;font-size:11px}.fx-alert.error{background:#fff1f2;color:#be123c}@media(max-width:800px){.fx-grid{grid-template-columns:1fr}}@media(max-width:550px){.fx-form{grid-template-columns:1fr}.fx-btn{grid-column:auto}}
</style>
@endpush
@push('scripts')
<script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)window.lucide.createIcons();});</script>
@endpush
