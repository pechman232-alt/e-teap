@extends('layouts.admin')

@section('page-title', 'Add Wedding Gift')
@section('page-subtitle', 'Record a wedding gift and track finance income')

@section('content')
<style>
.gift-form-page{--gold:#B7791F;--gold-dark:#986317;--gold-soft:#FBF5EA;--ink:#252525;--muted:#858B98;--line:#E9E6E0;--surface:#fff;color:var(--ink);width:100%;min-width:0}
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
/* Keep the guest suggestion menu above the following Gift Amount card. */
.gift-form-page .gf-guest-card{position:relative;z-index:50;overflow:visible}
.gift-form-page .gf-guest-card .gf-card-head{border-radius:16px 16px 0 0}
.gift-form-page .gf-guest-card .gf-card-body{border-radius:0 0 16px 16px}
.gift-form-page .gf-card:not(.gf-guest-card){position:relative;z-index:1}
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
.gift-form-page .gf-grid-3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.gift-form-page .gf-field{min-width:0}
.gift-form-page .gf-mode-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:18px}
.gift-form-page .gf-mode{display:flex;align-items:center;gap:11px;padding:14px;border:1px solid var(--line);border-radius:12px;background:#fff;cursor:pointer;transition:.18s}
.gift-form-page .gf-mode:has(input:checked){border-color:var(--gold);background:#FFFBF4;box-shadow:0 0 0 2px rgba(183,121,31,.07)}
.gift-form-page .gf-mode input{accent-color:var(--gold);width:16px;height:16px}
.gift-form-page .gf-mode strong{display:block;font-size:12px}
.gift-form-page .gf-mode small{display:block;color:var(--muted);font-size:10px;margin-top:3px}
.gift-form-page .gf-new-panel{padding:17px;background:#FCFBF8;border:1px dashed #D9C7A8;border-radius:12px}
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
.gift-form-page .gf-actions{display:flex;justify-content:flex-end;gap:9px;flex-wrap:wrap;margin:20px 0 28px}
.gift-form-page [hidden]{display:none!important}
.gift-form-page .gf-guest-search-wrap{position:relative;z-index:5}
.gift-form-page .gf-guest-results{position:absolute;top:calc(100% + 5px);left:0;right:0;max-height:280px;overflow-y:auto;overscroll-behavior:contain;background:#fff;border:1px solid #E5E7EB;border-radius:11px;box-shadow:0 12px 30px rgba(20,20,20,.16);padding:5px;z-index:1000}
.gift-form-page .gf-guest-result{display:flex;width:100%;align-items:center;gap:11px;padding:10px 11px;border:0;border-radius:8px;background:#fff;text-align:left;cursor:pointer;color:#292929}
.gift-form-page .gf-guest-result:hover,.gift-form-page .gf-guest-result:focus{background:#FBF5EA;outline:none}
.gift-form-page .gf-guest-result-avatar{width:34px;height:34px;flex:0 0 34px;border-radius:10px;background:#F8EEDC;color:#986317;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800}
.gift-form-page .gf-guest-result-name{font-size:12px;font-weight:750}
.gift-form-page .gf-guest-result-meta{font-size:10px;color:#858B98;margin-top:3px}
.gift-form-page .gf-selected-guest{display:flex;align-items:center;gap:9px;margin-top:10px;padding:11px 12px;border:1px solid #DCEBDD;border-radius:10px;background:#F5FBF5;color:#246B39;font-size:12px;font-weight:700}
.gift-form-page .gf-selected-guest button{margin-left:auto;border:0;background:transparent;color:#A33B3B;font-size:11px;font-weight:700;cursor:pointer}
@media(max-width:850px){.gift-form-page .gf-grid-3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.gift-form-page .gf-heading{font-size:19px}.gift-form-page .gf-card-head{padding:15px}.gift-form-page .gf-card-body{padding:15px}.gift-form-page .gf-grid,.gift-form-page .gf-grid-3,.gift-form-page .gf-mode-grid{grid-template-columns:1fr}.gift-form-page .gf-actions{display:grid;grid-template-columns:1fr 1fr}.gift-form-page .gf-actions .gf-btn{width:100%}}
</style>

<div class="gift-form-page">
    <div class="gf-top">
        <div>
            <h4 class="gf-heading">Add Wedding Gift</h4>
            <div class="gf-subtitle">Register a guest gift and automatically record finance income.</div>
        </div>
        <a href="{{ route('admin.gifts.index') }}" class="gf-btn gf-btn-light">
            <i data-lucide="arrow-left"></i> Back to Gift Register
        </a>
    </div>

    @if($errors->any())
        <div class="gf-alert">
            <strong>Please check the following:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.gifts.store') }}" id="weddingGiftCreateForm">
        @csrf

        <section class="gf-card gf-guest-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="users"></i></div>
                <div><h5 class="gf-card-title">Guest Information</h5><div class="gf-card-desc">Choose an existing guest or add a new guest.</div></div>
            </div>
            <div class="gf-card-body">
                <label class="gf-label">Guest type <span class="gf-required">*</span></label>
                <div class="gf-mode-grid">
                    <label class="gf-mode">
                        <input type="radio" name="guest_mode" value="existing" {{ old('guest_mode', old('new_guest_name') ? 'new' : 'existing') === 'existing' ? 'checked' : '' }}>
                        <span><strong>Existing Guest</strong><small>Select from Guest Management</small></span>
                    </label>
                    <label class="gf-mode">
                        <input type="radio" name="guest_mode" value="new" {{ old('guest_mode', old('new_guest_name') ? 'new' : 'existing') === 'new' ? 'checked' : '' }}>
                        <span><strong>Create New Guest</strong><small>Add a guest to the wedding system</small></span>
                    </label>
                </div>

                <div id="gfExistingGuest">

                    <label class="gf-label" for="guest_search">Search Guest <span class="gf-required">*</span></label>
                    <div class="gf-guest-search-wrap">
                        <input
                            type="search"
                            id="guest_search"
                            class="gf-control"
                            placeholder="Search by guest name or phone number..."
                            autocomplete="off"
                            aria-controls="gfGuestResults"
                            aria-expanded="false"
                            style="margin-bottom:0;"
                        >
                        <div id="gfGuestResults" class="gf-guest-results" role="listbox" hidden></div>
                    </div>
                    <div id="gfSelectedGuest" class="gf-selected-guest" hidden></div>

                    <label class="gf-label" for="guest_id" style="margin-top:13px;">Selected guest</label>
                    <select name="guest_id" id="guest_id" class="gf-control" style="display:none" aria-hidden="true">
                        <option value="">Choose a guest...</option>
                        @foreach($guests as $guest)
                            <option
                                value="{{ $guest->id }}"
                                data-search="{{ strtolower($guest->full_name.' '.$guest->phone.' '.$guest->guest_side) }}"
                                {{ (string) old('guest_id') === (string) $guest->id ? 'selected' : '' }}
                            >
                                {{ $guest->full_name }}{{ $guest->phone ? ' — '.$guest->phone : '' }}{{ $guest->guest_side ? ' ('.ucfirst($guest->guest_side).')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <div class="gf-hint">Search guests already registered in Guest Management. Select a result to attach it to this gift. Guests with existing gift records are excluded.</div>
                    <div id="gfNoGuestMatch" class="gf-hint" hidden>No matching guest found in the available guest list.</div>
                    @error('guest_id')<div class="gf-error">{{ $message }}</div>@enderror
                </div>

                <div id="gfNewGuest" class="gf-new-panel" hidden>
                    <div class="gf-grid">
                        <div class="gf-field">
                            <label class="gf-label" for="new_guest_name">Full name <span class="gf-required">*</span></label>
                            <input id="new_guest_name" type="text" name="new_guest_name" class="gf-control" value="{{ old('new_guest_name') }}" placeholder="Enter guest full name" maxlength="255">
                            @error('new_guest_name')<div class="gf-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="gf-field">
                            <label class="gf-label" for="new_guest_phone">Phone number</label>
                            <input id="new_guest_phone" type="text" name="new_guest_phone" class="gf-control" value="{{ old('new_guest_phone') }}" placeholder="Enter phone number" maxlength="30">
                            @error('new_guest_phone')<div class="gf-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="gf-field">
                            <label class="gf-label" for="new_guest_side">Guest side <span class="gf-required">*</span></label>
                            <select id="new_guest_side" name="new_guest_side" class="gf-control">
                                <option value="groom" {{ old('new_guest_side', 'groom') === 'groom' ? 'selected' : '' }}>Groom</option>
                                <option value="bride" {{ old('new_guest_side') === 'bride' ? 'selected' : '' }}>Bride</option>
                            </select>
                            @error('new_guest_side')<div class="gf-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="gf-field">
                            <label class="gf-label" for="new_guest_count">Guest count</label>
                            <input id="new_guest_count" type="number" name="new_guest_count" class="gf-control" value="{{ old('new_guest_count', 1) }}" min="1" max="20">
                            @error('new_guest_count')<div class="gf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="gf-hint" style="margin-top:12px"><i data-lucide="info" style="width:13px;height:13px;vertical-align:middle"></i> New guests are created with Pending RSVP status and receive an invitation code.</div>
                </div>
            </div>
        </section>

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="wallet"></i></div>
                <div><h5 class="gf-card-title">Gift Amount</h5><div class="gf-card-desc">Enter the amount received in USD, KHR, or both currencies.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-grid">
                    <div class="gf-currency">
                        <div class="gf-currency-top"><span class="gf-currency-name">US DOLLAR</span><span class="gf-currency-tag">USD $</span></div>
                        <input type="number" name="amount_usd" class="gf-control" min="0" step="0.01" value="{{ old('amount_usd', '0.00') }}" placeholder="0.00">
                        <div class="gf-hint">Original amount received in US dollars.</div>
                        @error('amount_usd')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-currency">
                        <div class="gf-currency-top"><span class="gf-currency-name">CAMBODIAN RIEL</span><span class="gf-currency-tag">KHR ៛</span></div>
                        <input type="number" name="amount_khr" class="gf-control" min="0" step="1" value="{{ old('amount_khr', '0') }}" placeholder="0">
                        <div class="gf-hint">Original amount received in Cambodian Riel.</div>
                        @error('amount_khr')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="gf-note" style="margin-top:15px"><i data-lucide="info"></i><span>You can enter USD and KHR together. The system converts KHR using the configured exchange rate and creates one linked Finance Income transaction.</span></div>
            </div>
        </section>

        <section class="gf-card">
            <div class="gf-card-head">
                <div class="gf-icon"><i data-lucide="calendar-check"></i></div>
                <div><h5 class="gf-card-title">Payment Information</h5><div class="gf-card-desc">Record the payment method, date, and any notes.</div></div>
            </div>
            <div class="gf-card-body">
                <div class="gf-grid">
                    <div class="gf-field">
                        <label class="gf-label" for="payment_method_id">Payment method</label>
                        <select name="payment_method_id" id="payment_method_id" class="gf-control">
                            <option value="">Select payment method</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method->id }}" {{ (string) old('payment_method_id') === (string) $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                            @endforeach
                        </select>
                        @error('payment_method_id')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-field">
                        <label class="gf-label" for="gift_date">Gift date <span class="gf-required">*</span></label>
                        <input type="date" name="gift_date" id="gift_date" class="gf-control" value="{{ old('gift_date', date('Y-m-d')) }}" required>
                        @error('gift_date')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="gf-field" style="grid-column:1/-1">
                        <label class="gf-label" for="notes">Additional notes</label>
                        <textarea name="notes" id="notes" class="gf-control" rows="4" maxlength="2000" placeholder="Optional notes about this gift...">{{ old('notes') }}</textarea>
                        @error('notes')<div class="gf-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <div class="gf-actions">
            <a href="{{ route('admin.gifts.index') }}" class="gf-btn gf-btn-light">Cancel</a>
            <button type="submit" class="gf-btn gf-btn-gold"><i data-lucide="save"></i> Save Wedding Gift</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const existingPanel = document.getElementById('gfExistingGuest');
    const newPanel = document.getElementById('gfNewGuest');
    const guestSelect = document.getElementById('guest_id');
    const guestSearch = document.getElementById('guest_search');
    const noGuestMatch = document.getElementById('gfNoGuestMatch');
    const modeInputs = document.querySelectorAll('input[name="guest_mode"]');

    const guestResults = document.getElementById('gfGuestResults');
    const selectedGuestBox = document.getElementById('gfSelectedGuest');

    // Build a real searchable dropdown from guests supplied by Guest Management.
    const guestOptions = guestSelect ? Array.from(guestSelect.options).filter(option => option.value) : [];

    function closeGuestResults() {
        if (!guestResults) return;
        guestResults.hidden = true;
        guestSearch.setAttribute('aria-expanded', 'false');
    }

    function showGuestResults() {
        if (!guestSearch || !guestSelect || !guestResults) return;
        const keyword = guestSearch.value.trim().toLocaleLowerCase();
        const matches = guestOptions.filter(option => {
            const text = (option.dataset.search || option.textContent).toLocaleLowerCase();
            return !keyword || text.includes(keyword);
        }).slice(0, 50);

        guestResults.replaceChildren();
        matches.forEach(option => {
            const label = option.textContent.trim().replace(/\s+/g, ' ');
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'gf-guest-result';
            button.setAttribute('role', 'option');

            const avatar = document.createElement('span');
            avatar.className = 'gf-guest-result-avatar';
            avatar.textContent = label.charAt(0).toUpperCase();

            const details = document.createElement('span');
            const name = document.createElement('span');
            name.className = 'gf-guest-result-name';
            name.textContent = label;
            details.appendChild(name);

            button.appendChild(avatar);
            button.appendChild(details);
            button.addEventListener('click', function () {
                guestSelect.value = option.value;
                guestSearch.value = label;
                selectedGuestBox.textContent = '';
                const message = document.createElement('span');
                message.textContent = '✓ Selected: ' + label;
                selectedGuestBox.appendChild(message);
                const clearButton = document.createElement('button');
                clearButton.type = 'button';
                clearButton.textContent = 'Change';
                clearButton.addEventListener('click', function () {
                    guestSelect.value = '';
                    guestSearch.value = '';
                    selectedGuestBox.hidden = true;
                    guestSearch.focus();
                    showGuestResults();
                });
                selectedGuestBox.appendChild(clearButton);
                selectedGuestBox.hidden = false;
                noGuestMatch.hidden = true;
                closeGuestResults();
            });
            guestResults.appendChild(button);
        });

        guestResults.hidden = matches.length === 0;
        guestSearch.setAttribute('aria-expanded', matches.length ? 'true' : 'false');
        noGuestMatch.hidden = matches.length !== 0 || keyword.length === 0;
    }

    if (guestSearch && guestSelect && guestResults) {
        guestSearch.addEventListener('input', function () {
            guestSelect.value = '';
            selectedGuestBox.hidden = true;
            showGuestResults();
        });
        guestSearch.addEventListener('focus', showGuestResults);
        guestSearch.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeGuestResults();
        });
        document.addEventListener('click', function (event) {
            if (!event.target.closest('.gf-guest-search-wrap')) closeGuestResults();
        });

        // Restore the selected guest if the form was returned with validation errors.
        const oldSelected = guestSelect.selectedOptions[0];
        if (oldSelected && oldSelected.value) {
            guestSearch.value = oldSelected.textContent.trim().replace(/\s+/g, ' ');
            selectedGuestBox.textContent = '✓ Selected: ' + guestSearch.value;
            selectedGuestBox.hidden = false;
        }
    }

    function updateGuestMode() {
        const selected = document.querySelector('input[name="guest_mode"]:checked');
        const isNew = selected && selected.value === 'new';

        existingPanel.hidden = !!isNew;
        newPanel.hidden = !isNew;
        guestSelect.disabled = !!isNew;
        if (guestSearch) {
            guestSearch.disabled = !!isNew;
            if (isNew) {
                guestSearch.value = '';
                guestSelect.value = '';
                selectedGuestBox.hidden = true;
                closeGuestResults();
            }
        }

        newPanel.querySelectorAll('input, select').forEach(function (field) {
            field.disabled = !isNew;
        });
    }

    modeInputs.forEach(function (input) {
        input.addEventListener('change', updateGuestMode);
    });

    updateGuestMode();
});
</script>
@endsection
