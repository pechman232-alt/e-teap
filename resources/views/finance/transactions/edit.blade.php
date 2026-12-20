
@extends('layouts.admin')

@section('title', 'Edit Transaction')
@section('page-title', 'Edit Transaction')
@section('page-subtitle', 'Update your financial transaction details.')

@section('content')

<div class="transaction-form-page">

    <div class="form-page-heading">
        <div>
            <h2>Edit Transaction</h2>
            <p>Update the information for this transaction.</p>
        </div>

        <a href="{{ route('admin.finance.transactions.index') }}" class="back-link">
            <i data-lucide="arrow-left"></i>
            Back to Transactions
        </a>
    </div>

    <div class="form-panel">

        <div class="form-panel-heading">
            <div class="form-panel-icon">
                <i data-lucide="pencil"></i>
            </div>

            <div>
                <h3>Transaction Details</h3>
                <p>Update the fields you want to change.</p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('admin.finance.transactions.update', $transaction) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('finance.transactions._form')

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
.transaction-form-page {max-width:950px;color:#1e293b;}
.form-page-heading {
    display:flex;justify-content:space-between;align-items:center;
    gap:15px;margin-bottom:20px;
}
.form-page-heading h2 {font-size:21px;font-weight:800;margin:0;}
.form-page-heading p {font-size:12px;color:#94a3b8;margin:6px 0 0;}
.back-link {
    display:inline-flex;align-items:center;gap:7px;
    color:#64748b;font-size:11px;font-weight:700;
}
.back-link svg {width:15px;height:15px;}
.form-panel {
    padding:24px;background:#fff;border:1px solid #edf0f2;
    border-radius:15px;box-shadow:0 3px 12px rgba(15,23,42,.025);
}
.form-panel-heading {
    display:flex;align-items:center;gap:12px;
    padding-bottom:20px;margin-bottom:22px;border-bottom:1px solid #edf0f2;
}
.form-panel-icon {
    width:42px;height:42px;display:grid;place-items:center;
    border-radius:12px;background:#f0fdf4;color:#16a34a;
}
.form-panel-icon svg {width:20px;height:20px;}
.form-panel-heading h3 {font-size:14px;font-weight:800;margin:0;}
.form-panel-heading p {font-size:10px;color:#94a3b8;margin:5px 0 0;}
@media(max-width:600px) {
    .form-page-heading {align-items:flex-start;flex-direction:column;}
    .form-panel {padding:17px;}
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
