
@extends('layouts.admin')

@section('page-title', 'Wedding Gift Register')
@section('page-subtitle', 'Manage wedding gifts and finance income')

@section('content')

<style>
/* =========================================================
   WEDDING GIFT REGISTER
   Self-contained responsive styles; does not require Bootstrap
========================================================= */
.gift-page,
.gift-page * { box-sizing: border-box; }
.gift-page {
    --gift-gold: #B7791F;
    --gift-border: #E8E5DF;
    --gift-muted: #858B98;
    --gift-bg: #FAF9F7;
    width: 100%;
    min-width: 0;
    color: #292929;
}

/* Basic layout utilities used by this Blade view */
.gift-page .d-flex { display: flex !important; }
.gift-page .d-inline { display: inline !important; }
.gift-page .d-inline-flex { display: inline-flex !important; }
.gift-page .justify-content-between { justify-content: space-between !important; }
.gift-page .justify-content-end { justify-content: flex-end !important; }
.gift-page .align-items-center { align-items: center !important; }
.gift-page .flex-wrap { flex-wrap: wrap !important; }
.gift-page .gap-2 { gap: 8px !important; }
.gift-page .gap-3 { gap: 12px !important; }
.gift-page .mb-1 { margin-bottom: 4px !important; }
.gift-page .mb-4 { margin-bottom: 24px !important; }
.gift-page .mt-1 { margin-top: 4px !important; }
.gift-page .mt-3 { margin-top: 12px !important; }
.gift-page .me-1 { margin-right: 4px !important; }
.gift-page .p-3 { padding: 16px !important; }
.gift-page .text-end { text-align: right !important; }
.gift-page .text-center { text-align: center !important; }
.gift-page .text-nowrap { white-space: nowrap !important; }
.gift-page .w-100 { width: 100% !important; }
.gift-page .small { font-size: 12px; }
.gift-page .text-muted { color: #858B98 !important; }
.gift-page .text-dark { color: #292929 !important; }
.gift-page .fw-bold { font-weight: 700 !important; }
.gift-page .fw-semibold { font-weight: 600 !important; }

/* Page heading */
.gift-page .gift-heading {
    font-size: 21px;
    font-weight: 800;
    color: #252525;
    letter-spacing: -.5px;
}
.gift-page .gift-subtitle { color: var(--gift-muted); font-size: 13px; }
.gift-page .gift-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: var(--gift-gold);
    color: #fff;
    border: 1px solid var(--gift-gold);
    border-radius: 11px;
    padding: 11px 18px;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none;
    transition: .2s;
}
.gift-page .gift-add-btn:hover {
    background: #986317;
    border-color: #986317;
    color: #fff;
    transform: translateY(-1px);
}

/* Summary cards: CSS Grid controls the columns, not Bootstrap */
.gift-page .gift-stats-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    width: 100%;
    margin: 0 0 24px !important;
}
.gift-page .gift-stats-grid > [class*="col-"] {
    width: auto !important;
    max-width: none !important;
    min-width: 0;
    padding: 0 !important;
}
.gift-page .gift-stat {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    width: 100%;
    min-height: 150px;
    height: 100%;
    padding: 20px;
    background: #fff;
    border: 1px solid var(--gift-border);
    border-radius: 16px;
    transition: .2s;
}
.gift-page .gift-stat:hover {
    border-color: #D9C39F;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,.04);
}
.gift-page .gift-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}
.gift-page .gift-stat-label { color: #777F8D; font-size: 12px; font-weight: 600; }
.gift-page .gift-stat-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 38px;
    border-radius: 11px;
}
.gift-page .gift-stat-icon svg { width: 19px; height: 19px; }
.gift-page .gift-stat-value {
    font-size: clamp(21px, 2vw, 27px);
    font-weight: 800;
    letter-spacing: -.7px;
    color: #262626;
    margin: 15px 0 3px;
    line-height: 1.2;
    overflow-wrap: anywhere;
}
.gift-page .gift-stat-note { color: #9A9FA9; font-size: 11px; }

/* Gift records card */
.gift-page .gift-card {
    width: 100%;
    min-width: 0;
    background: #fff;
    border: 1px solid var(--gift-border);
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,.025);
}
.gift-page .gift-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px 22px;
    border-bottom: 1px solid #F0EFEC;
}
.gift-page .gift-section-title {
    font-size: 15px;
    font-weight: 800;
    color: #292929;
    margin: 0;
}
.gift-page .badge {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    font-weight: 700;
}
.gift-page .rounded-pill { border-radius: 999px !important; }
.gift-page .px-3 { padding-left: 12px !important; padding-right: 12px !important; }
.gift-page .py-2 { padding-top: 8px !important; padding-bottom: 8px !important; }

/* Search and date filters */
.gift-page .gift-search { width: 100%; }
.gift-page .gift-search .row {
    display: grid !important;
    grid-template-columns: minmax(220px, 2fr) minmax(145px, 1fr) minmax(145px, 1fr) 52px;
    gap: 12px !important;
    align-items: end;
    width: 100%;
    margin: 0 !important;
}
.gift-page .gift-search .row > [class*="col-"] {
    width: auto !important;
    max-width: none !important;
    min-width: 0;
    padding: 0 !important;
}
.gift-page .gift-search label { display: block; margin: 0 0 7px; }
.gift-page .gift-search .form-control {
    display: block;
    width: 100%;
    min-height: 44px;
    padding: 10px 12px;
    background: #fff;
    color: #374151;
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    font-size: 13px;
    box-shadow: none;
}
.gift-page .gift-search .form-control:focus {
    outline: none;
    border-color: var(--gift-gold);
    box-shadow: 0 0 0 3px rgba(183,121,31,.10);
}
.gift-page .gift-filter-btn {
    width: 48px !important;
    min-width: 48px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #292929;
    color: #fff;
    border: 0;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}
.gift-page .gift-filter-btn:hover { background: #444; color: #fff; }
.gift-page .gift-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    margin-top: 10px;
    padding: 0 13px;
    border: 1px solid #E5E7EB;
    border-radius: 9px;
    background: #fff;
    color: #64748B;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}

/* Table */
.gift-page .table-responsive {
    display: block;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.gift-page .gift-table {
    width: 100% !important;
    min-width: 850px;
    margin: 0;
    border-collapse: collapse;
    border-spacing: 0;
}
.gift-page .gift-table thead th {
    padding: 15px 17px;
    background: #FAF9F7;
    color: #858B98;
    border-bottom: 1px solid #EEECE8;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .65px;
    white-space: nowrap;
    text-align: left;
}
.gift-page .gift-table tbody td {
    padding: 15px 17px;
    border-bottom: 1px solid #F1F0ED;
    vertical-align: middle;
    font-size: 12px;
    color: #4B5563;
    text-align: left;
}
.gift-page .gift-table th:last-child,
.gift-page .gift-table td:last-child { text-align: right; }
.gift-page .gift-table tbody tr:last-child td { border-bottom: 0; }
.gift-page .gift-table tbody tr:hover { background: #FFFEFC; }
.gift-page .gift-avatar {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8EEDC;
    color: #9B671F;
    font-size: 14px;
    font-weight: 800;
}
.gift-page .gift-guest-name { color: #292929; font-size: 13px; font-weight: 700; }
.gift-page .gift-guest-phone { color: #9A9FA9; font-size: 11px; margin-top: 3px; }
.gift-page .gift-amount { font-weight: 700; color: #374151; white-space: nowrap; }
.gift-page .gift-total { color: #16834A; font-weight: 800; white-space: nowrap; }
.gift-page .gift-payment {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    background: #F5F6F8;
    color: #596273;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}
.gift-page .gift-action {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    background: #fff;
    text-decoration: none;
    transition: .2s;
    cursor: pointer;
    vertical-align: middle;
}
.gift-page .gift-action svg { width: 15px; height: 15px; }
.gift-page .gift-action-edit { color: #64748B; }
.gift-page .gift-action-edit:hover { background: #EFF6FF; border-color: #BFDBFE; color: #2563EB; }
.gift-page .gift-action-delete { color: #DC6464; }
.gift-page .gift-action-delete:hover { background: #FEF2F2; border-color: #FECACA; color: #DC2626; }
.gift-page .gift-empty { padding: 65px 20px !important; text-align: center !important; }
.gift-page .gift-empty-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #F8F3E9;
    color: var(--gift-gold);
    border-radius: 17px;
}
.gift-page .gift-empty-icon svg { width: 27px; height: 27px; }

/* Pagination */
.gift-page .gift-pagination { padding: 17px 22px; border-top: 1px solid #F0EFEC; }
.gift-page .gift-pagination nav p { font-size: 12px; color: #858B98; }
.gift-page .pagination { display: flex; flex-wrap: wrap; margin: 0; padding: 0; list-style: none; }
.gift-page .pagination .page-link {
    display: block;
    border-radius: 7px;
    margin: 0 2px;
    padding: 7px 11px;
    color: #64748B;
    font-size: 12px;
    text-decoration: none;
    border: 1px solid #E5E7EB;
}
.gift-page .pagination .active .page-link { background: var(--gift-gold); border-color: var(--gift-gold); color: #fff; }

/* Tablet */
@media (max-width: 1100px) {
    .gift-page .gift-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .gift-page .gift-search .row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .gift-page .gift-search .row > :first-child { grid-column: 1 / -1; }
}

/* Mobile */
@media (max-width: 600px) {
    .gift-page .gift-heading { font-size: 18px; }
    .gift-page .gift-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .gift-page .gift-stat { min-height: 132px; padding: 14px; }
    .gift-page .gift-stat-label { font-size: 10px; }
    .gift-page .gift-stat-value { font-size: 20px; }
    .gift-page .gift-card-header { padding: 16px; }
    .gift-page .gift-pagination { padding: 15px; }
    .gift-page .gift-search .row { grid-template-columns: 1fr 1fr; gap: 10px !important; }
    .gift-page .gift-search .row > :first-child,
    .gift-page .gift-search .row > :last-child { grid-column: 1 / -1; }
    .gift-page .gift-content-padding { padding: 14px !important; }
}
@media (max-width: 360px) {
    .gift-page .gift-stats-grid { grid-template-columns: 1fr; }
}
</style>

<div class="gift-page">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="gift-heading mb-1">Wedding Gift Register</h4>
            <div class="gift-subtitle">
                Manage guest gifts and automatically track finance income.
            </div>
        </div>

        <a href="{{ route('admin.gifts.create') }}" class="btn gift-add-btn">
            <i data-lucide="plus" class="me-1"></i>
            Add Gift
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4 gift-stats-grid">

        <div class="col-6 col-xl-3">
            <div class="gift-stat">
                <div class="gift-stat-top">
                    <span class="gift-stat-label">Total Gift Records</span>
                    <span class="gift-stat-icon" style="background:#F8EEDC;color:#A66C19;">
                        <i data-lucide="gift"></i>
                    </span>
                </div>
                <div class="gift-stat-value">
                    {{ number_format($summary['total_gifts']) }}
                </div>
                <div class="gift-stat-note">Guests who gave gifts</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="gift-stat">
                <div class="gift-stat-top">
                    <span class="gift-stat-label">Total Gift Value</span>
                    <span class="gift-stat-icon" style="background:#DCFCE7;color:#15803D;">
                        <i data-lucide="wallet"></i>
                    </span>
                </div>
                <div class="gift-stat-value" style="color:#16834A;">
                    ${{ number_format($summary['total_usd'], 2) }}
                </div>
                <div class="gift-stat-note">Converted to USD</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="gift-stat">
                <div class="gift-stat-top">
                    <span class="gift-stat-label">Original USD</span>
                    <span class="gift-stat-icon" style="background:#EDEBFF;color:#6956C8;">
                        <i data-lucide="dollar-sign"></i>
                    </span>
                </div>
                <div class="gift-stat-value">
                    ${{ number_format($summary['total_usd_original'], 2) }}
                </div>
                <div class="gift-stat-note">USD received</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="gift-stat">
                <div class="gift-stat-top">
                    <span class="gift-stat-label">Original KHR</span>
                    <span class="gift-stat-icon" style="background:#E0F2FE;color:#0369A1;">
                        <i data-lucide="banknote"></i>
                    </span>
                </div>
                <div class="gift-stat-value">
                    {{ number_format($summary['total_khr']) }} ៛
                </div>
                <div class="gift-stat-note">KHR received</div>
            </div>
        </div>

    </div>

    {{-- Gift Records --}}
    <div class="gift-card">

        <div class="gift-card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="gift-section-title">Gift Records</h5>
                    <div class="gift-subtitle mt-1">
                        View, search and manage all wedding gifts.
                    </div>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#F8EEDC;color:#986317;font-size:11px;">
                    {{ number_format($gifts->total()) }} Records
                </span>
            </div>
        </div>

        <div class="p-3 p-md-4 gift-content-padding">

            {{-- Filters --}}
            <form method="GET" class="gift-search mb-4">
                <div class="row g-2 align-items-end">

                    <div class="col-12 col-lg-5">
                        <label class="form-label small fw-semibold text-secondary">
                            Search Guest
                        </label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search guest name or phone..."
                        >
                    </div>

                    <div class="col-6 col-lg-3">
                        <label class="form-label small fw-semibold text-secondary">
                            From Date
                        </label>
                        <input
                            type="date"
                            name="from"
                            value="{{ request('from') }}"
                            class="form-control"
                        >
                    </div>

                    <div class="col-6 col-lg-3">
                        <label class="form-label small fw-semibold text-secondary">
                            To Date
                        </label>
                        <input
                            type="date"
                            name="to"
                            value="{{ request('to') }}"
                            class="form-control"
                        >
                    </div>

                    <div class="col-8 col-lg-1">
                        <button type="submit" class="btn gift-filter-btn w-100">
                            <i data-lucide="search"></i>
                        </button>
                    </div>

                    @if(request()->filled('search') || request()->filled('from') || request()->filled('to'))
                        <div class="col-4 col-lg-12">
                            <a href="{{ route('admin.gifts.index') }}"
                               class="gift-reset-btn d-inline-flex">
                                <i data-lucide="rotate-ccw" class="me-1"></i>
                                Clear filters
                            </a>
                        </div>
                    @endif

                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table gift-table align-middle">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Gift Date</th>
                            <th>USD</th>
                            <th>KHR</th>
                            <th>Total USD</th>
                            <th>Payment</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($gifts as $gift)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="gift-avatar">
                                        {{ strtoupper(substr($gift->guest->full_name ?? '?', 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="gift-guest-name">
                                            {{ $gift->guest->full_name ?? 'Guest deleted' }}
                                        </div>
                                        <div class="gift-guest-phone">
                                            {{ $gift->guest->phone ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-nowrap">
                                {{ $gift->gift_date->format('d M Y') }}
                            </td>

                            <td class="gift-amount">
                                ${{ number_format($gift->amount_usd, 2) }}
                            </td>

                            <td class="gift-amount">
                                {{ number_format($gift->amount_khr) }} ៛
                            </td>

                            <td class="gift-total">
                                ${{ number_format($gift->total_usd_snapshot, 2) }}
                            </td>

                            <td>
                                <span class="gift-payment">
                                    <i data-lucide="wallet" style="width:13px;height:13px;"></i>
                                    {{ $gift->paymentMethod->name ?? '-' }}
                                </span>
                            </td>

                            <td class="text-end text-nowrap">
                                <a
                                    href="{{ route('admin.gifts.edit', $gift) }}"
                                    class="gift-action gift-action-edit"
                                    title="Edit Gift"
                                >
                                    <i data-lucide="pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.gifts.destroy', $gift) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this gift and its linked finance income?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="gift-action gift-action-delete"
                                        title="Delete Gift"
                                    >
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="gift-empty">
                                <div class="gift-empty-icon">
                                    <i data-lucide="gift"></i>
                                </div>
                                <div class="fw-bold text-dark mb-1">
                                    No gift records found
                                </div>
                                <div class="text-muted small">
                                    Add a gift record or change your search filters.
                                </div>
                                <a href="{{ route('admin.gifts.create') }}"
                                   class="btn gift-add-btn mt-3">
                                    <i data-lucide="plus" class="me-1"></i>
                                    Add First Gift
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($gifts->hasPages())
            <div class="gift-pagination">
                {{ $gifts->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
