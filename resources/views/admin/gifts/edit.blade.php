@extends('layouts.admin')

@section('page-title', 'Edit Wedding Gift')
@section('page-subtitle', 'Update gift details and linked finance income')

@section('content')
<style>
.gift-form-page{--gold:#B7791F;--gold-dark:#986317;--gold-soft:#FBF5EA;--ink:#252525;--muted:#858B98;--line:#E9E6E0;color:var(--ink);width:100%;min-width:0}
.gift-form-page *{box-sizing:border-box}
.gift-form-page .gf-heading{font-size:22px;font-weight:800;letter-spacing:-.45px;margin:0 0 5px}
.gift-form-page .gf-subtitle{font-size:13px;color:var(--muted)}
.gift-form-page .gf-top{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:22px}
.gift-form-page .gf-btn{min-height:42px;padding:10px 17px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;font-size:13px;font-weight:700;cursor:pointer;transition:.18s}
.gift-form-page .gf-btn-gold{background:var(--gold);border:1px solid var(--gold);color:#fff}
.gift-form-page .gf-btn-gold:hover{background:var(--gold-dark);border-color:var(--gold-dark);color:#fff;transform:translateY(-1px)}
.gift-form-page .gf-btn-light{background:#fff;border:1px solid var(--line);color:#626B78}
.gift-form-page .gf-btn-light:hover{background:#F8F8F7;color:#333}
.gift-form-page .gf-card{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;margin-bottom:17px;box-shadow:0 3px 14px rgba(25,25,25,.025)}
.gift-form-page .gf-card-head{display:flex;align-items:center;gap:12px;padding:17px 21px;border-bottom:1px solid #F0EFEC}
.gift-form-page .gf-icon{width:39px;height:39px;flex:0 0 39px;border-radius:11px;background:var(--gold-soft);color:var(--gold);display:flex;align-items:center;justify-content:center}
.gift-form-page .gf-icon svg{width:19px;height:19px}
.gift-form-page .gf-card-title{font-size:14px;font-weight:800;margin:0}
.gift-form-page .gf-card-desc{font-size:11px;color:var(--muted);margin-top:3px}
.gift-form-page .gf-card-body{padding:21px}
.gift-form-page .gf-label{display:block;font-size:12px;font-weight:700;color:#505866;margin-bottom:7px}
.gift-form-page .gf-required{color:#DC5353}
.gift-form-page .gf-control{display:block;width:100%;min-height:44px;padding:10px 12px;border:1px solid #E2E5E9;border-radius:10px;background:#fff;color:#333;font:inherit;font-size:13px;outline:none;transition:.18s}
.gift-form-page textarea.gf-control{min-height:100px;resize:vertical}
.gift-form-page .gf-control:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(183,121,31,.10)}
.gift-form-page .gf-control::placeholder{color:#A5ABB4}
.gift-form-page .gf-hint{font-size:11px;color:var(--muted);margin-top:6px;line-height:1.5}
.gift-form-page .gf-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.gift-form-page .gf-field{min-width:0}
.gift-form-page .gf-profile{display:flex;align-items:center;gap:14px;padding:16px;border:1px solid #F0E8D9;background:#FCFBF8;border-radius:13px}
.gift-form-page .gf-avatar{width:48px;height:48px;flex:0 0 48px;border-radius:14px;background:var(--gold-soft);color:var(--gold-dark);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800}
.gift-form-page .gf-guest-name{font-size:14px;font-weight:800}
.gift-form-page .gf-guest-meta{font-size:11px;color:var(--muted);margin-top:4px}
.gift-form-page .gf-status{margin-left:auto;white-space:nowrap;padding:6px 10px;border-radius:20px;background:var(--gold-soft);color:var(--gold-dark);font-size:10px;font-weight:800}
.gift-form-page .gf-currency{height:100%;padding:16px;border:1px solid var(--line);border-radius:13px;background:#fff}
.gift-form-page .gf-currency-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:11px}
.gift-form-page .gf-currency-name{font-size:11px;font-weight:800;letter-spacing:.45px;color:#697281}
.gift-form-page .gf-currency-tag{font-size:11px;font-weight:800;color:var(--gold-dark);background:var(--gold-soft);padding:6px 9px;border-radius:7px}
.gift-form-page .gf-currency .gf-control{font-size:18px;font-weight:750;min-height:50px}
.gift-form-page .gf-note{display:flex;align-items:flex-start;gap:9px;padding:12px 14px;border:1px solid #F0E4CE;border-radius:10px;background:#FFFBF4;color:#80602F;font-size:11px;line-height:1.55}
.gift-form-page .gf-note svg{width:16px;height:16px;flex:0 0 16px;margin-top:1px}
.gift-form-page .gf-error{font-size:11px;color:#C93636;margin-top:6px}
.gift-form-page .gf-alert{padding:14px 17px;border:1px solid #F3CACA;border-radius:11px;background:#FFF5F5;color:#A72F2F;font-size:12px;margin-bottom:17px}
.gift-form-page .gf-alert ul{margin:7px 0 0;padding-left:18px}
.gift-form-page .gf-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.gift-form-page .gf-summary-item{padding:14px;border:1px solid var(--line);border-radius:11px;background:#FCFCFB}
.gift-form-page .gf-summary-label{font-size:11px;color:var(--muted);margin-bottom:6px}
.gift-form-page .gf-summary-value{font-size:17px;font-weight:800;overflow-wrap:anywhere}
.gift-form-page .gf-actions{display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap;margin:20px 0 28px}
@media(max-width:850px){.gift-form-page .gf-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.gift-form-page .gf-heading{font-size:19px}.gift-form-page .gf-card-head{padding:15px}.gift-form-page .gf-card-body{padding:15px}.gift-form-page .gf-grid{grid-template-columns:1fr}.gift-form-page .gf-summary{grid-template-columns:1fr 1fr}.gift-form-page .gf-status{display:none}.gift-form-page .gf-actions{display:grid;grid-template-columns:1fr 1fr}.gift-form-page .gf-actions .gf-btn{width:100%}}
</style>

<div class="gift-form-page">
    <div class="gf-top">
        <div>
            <h4 class="gf-heading">Edit Wedding Gift</h4>
            <div class="gf-subtitle">Update the gift record and keep its finance income synchronized.</div>
        </div>
        <a href="{{ route('admin.gifts.index') }}" class="gf-btn gf-btn-light"><i data-lucide="arrow-left"></i> Back to Gift Register</a>
    </div>

    @if($errors->any())
        <div class="gf-alert">
            <strong>Please check the following:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.gifts.update', $gift) }}">
        @csrf
        @method('PUT')

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="user-round"></i></div>
                <div><h5 class="gf-card-title">Guest Information</h5><div class="gf-card-desc">This gift remains associated with its registered guest.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-profile">
                    <div class="gf-avatar">{{ strtoupper(substr($gift->guest->full_name ?? '?', 0, 1)) }}</div>
                    <div>
                        <div class="gf-guest-name">{{ $gift->guest->full_name ?? 'Guest deleted' }}</div>
                        <div class="gf-guest-meta"><i data-lucide="phone" style="width:12px;height:12px;vertical-align:middle"></i> {{ $gift->guest->phone ?? 'No phone number' }}</div>
                    </div>
                    <span class="gf-status">Gift Registered</span>
                </div>
                <div class="gf-note" style="margin-top:13px"><i data-lucide="info"></i><span>Guest identity is locked for this record to prevent accidental duplicate gift registration. To update guest details, use Guest Management.</span></div>
            </div>
        </section>

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="wallet"></i></div>
                <div><h5 class="gf-card-title">Gift Amount</h5><div class="gf-card-desc">Update the original amounts received in either or both currencies.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-grid">
                    <div class="gf-currency">
                        <div class="gf-currency-top"><span class="gf-currency-name">US DOLLAR</span><span class="gf-currency-tag">USD $</span></div>
                        <input type="number" name="amount_usd" class="gf-control" min="0" step="0.01" value="{{ old('amount_usd', $gift->amount_usd) }}" placeholder="0.00">
                        <div class="gf-hint">Original amount received in US dollars.</div>
                        @error('amount_usd')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-currency">
                        <div class="gf-currency-top"><span class="gf-currency-name">CAMBODIAN RIEL</span><span class="gf-currency-tag">KHR ៛</span></div>
                        <input type="number" name="amount_khr" class="gf-control" min="0" step="1" value="{{ old('amount_khr', $gift->amount_khr) }}" placeholder="0">
                        <div class="gf-hint">Original amount received in Cambodian Riel.</div>
                        @error('amount_khr')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="gf-note" style="margin-top:15px"><i data-lucide="info"></i><span>Saving changes updates the linked Finance Income transaction. The controller recalculates the USD total using the current configured exchange rate.</span></div>
            </div>
        </section>

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="calendar-check"></i></div>
                <div><h5 class="gf-card-title">Payment Information</h5><div class="gf-card-desc">Update the payment method, gift date, and notes.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-grid">
                    <div class="gf-field">
                        <label class="gf-label" for="payment_method_id">Payment method</label>
                        <select name="payment_method_id" id="payment_method_id" class="gf-control">
                            <option value="">Select payment method</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" {{ (string) old('payment_method_id', $gift->payment_method_id) === (string) $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                            @endforeach
                        </select>
                        @error('payment_method_id')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-field">
                        <label class="gf-label" for="gift_date">Gift date <span class="gf-required">*</span></label>
                        <input type="date" name="gift_date" id="gift_date" class="gf-control" value="{{ old('gift_date', $gift->gift_date ? $gift->gift_date->format('Y-m-d') : '') }}" required>
                        @error('gift_date')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-field" style="grid-column:1/-1">
                        <label class="gf-label" for="notes">Additional notes</label>
                        <textarea name="notes" id="notes" class="gf-control" rows="4" maxlength="2000" placeholder="Optional notes about this gift...">{{ old('notes', $gift->notes) }}</textarea>
                        @error('notes')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="receipt"></i></div>
                <div><h5 class="gf-card-title">Saved Gift Snapshot</h5><div class="gf-card-desc">Current saved values before submitting your changes.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-summary">
                    <div class="gf-summary-item"><div class="gf-summary-label">Original USD</div><div class="gf-summary-value">${{ number_format((float) $gift->amount_usd, 2) }}</div></div>
                    <div class="gf-summary-item"><div class="gf-summary-label">Original KHR</div><div class="gf-summary-value">{{ number_format((float) $gift->amount_khr) }} ៛</div></div>
                    <div class="gf-summary-item"><div class="gf-summary-label">Saved Total USD</div><div class="gf-summary-value" style="color:#16834A">${{ number_format((float) $gift->total_usd_snapshot, 2) }}</div></div>
                </div>
                <div class="gf-hint" style="margin-top:12px">Saved exchange rate: 1 USD = {{ number_format((float) $gift->exchange_rate_snapshot, 2) }} KHR</div>
            </div>
        </section>

        <div class="gf-actions">
            <a href="{{ route('admin.gifts.index') }}" class="gf-btn gf-btn-light">Cancel</a>
            <button type="submit" class="gf-btn gf-btn-gold"><i data-lucide="save"></i> Update Wedding Gift</button>
        </div>
    </form>
</div>
@endsection
