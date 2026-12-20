@extends('layouts.admin')

@section('title', 'Add Transaction')
@section('page-title', 'Add Transaction')
@section('page-subtitle', 'Record a new income or expense.')

@section('content')
<div class="finance-create-page">
    <div class="create-heading">
        <div>
            <div class="create-eyebrow"><span></span> FINANCIAL MANAGEMENT</div>
            <h2>New Transaction</h2>
            <p>Enter your financial transaction details below.</p>
        </div>
        <a href="{{ route('admin.finance.transactions.index') }}" class="back-link">
            <i data-lucide="arrow-left"></i>
            Back to Transactions
        </a>
    </div>

    <form method="POST"
          action="{{ route('admin.finance.transactions.store') }}"
          enctype="multipart/form-data">
        @csrf
        @include('finance.transactions._form')
    </form>
</div>
@endsection

@push('styles')
<style>
.finance-create-page{width:100%;max-width:1400px;margin:0 auto}.create-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 22px}.create-eyebrow{display:flex;align-items:center;gap:8px;margin-bottom:8px;color:#15803d;font-size:9px;font-weight:800;letter-spacing:1.4px}.create-eyebrow span{width:7px;height:7px;border-radius:50%;background:#16a34a}.create-heading h2{margin:0;color:#172033;font-size:23px;font-weight:800;letter-spacing:-.7px}.create-heading p{margin:6px 0 0;color:#94a3b8;font-size:11px}.back-link{display:inline-flex;align-items:center;gap:7px;padding:10px 13px;border:1px solid #e7ebef;border-radius:9px;background:#fff;color:#64748b;text-decoration:none;font-size:10px;font-weight:700;white-space:nowrap;transition:.2s}.back-link:hover{border-color:#bbf7d0;color:#15803d;background:#f7fdf8}.back-link svg{width:14px;height:14px}
@media(max-width:600px){.create-heading{align-items:flex-start;flex-direction:column}.create-heading h2{font-size:20px}.back-link{width:100%;justify-content:center}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) window.lucide.createIcons();
});
</script>
@endpush
