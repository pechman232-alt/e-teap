<div class="stat-card opening-balance-card">

    {{-- CARD HEADER --}}
    <div class="stat-top">
        <div>
            <div class="stat-label">Opening Balance</div>
            <div class="opening-subtitle">
                Shared starting balance
            </div>
        </div>

        <div class="stat-icon opening-icon">
            <i data-lucide="wallet"></i>
        </div>
    </div>

    {{-- BALANCE VALUE --}}
    <div class="stat-value opening-value">
        ${{ number_format((float) $openingBalance, 2) }}
    </div>

    <div class="stat-footer">
        <span class="stat-indicator opening-indicator"></span>
        <span>Shared between both administrators</span>
    </div>

    {{-- UPDATE FORM --}}
    <form
        method="POST"
        action="{{ route('admin.finance.opening-balance.update') }}"
        class="opening-balance-form"
    >
        @csrf

        <label for="opening_balance_usd">
            Set Opening Balance (USD)
        </label>

        <div class="opening-input-group">
            <span class="currency-symbol">$</span>

            <input
                type="number"
                id="opening_balance_usd"
                name="opening_balance_usd"
                value="{{ old('opening_balance_usd', number_format((float) $openingBalance, 2, '.', '')) }}"
                min="0"
                max="9999999999999999"
                step="0.01"
                placeholder="0.00"
                required
            >

            <button type="submit">
                <i data-lucide="save"></i>
                <span>Save</span>
            </button>
        </div>

        @error('opening_balance_usd')
            <div class="opening-error">
                <i data-lucide="alert-circle"></i>
                {{ $message }}
            </div>
        @enderror
    </form>

</div>

<style>
/* ========================================
   OPENING BALANCE CARD
======================================== */

.opening-balance-card {
    position: relative;
    overflow: hidden;
    border: 1px solid #dbeafe !important;
    background: linear-gradient(
        145deg,
        #ffffff 0%,
        #f8fbff 100%
    ) !important;
}

/* Header */

.opening-balance-card .stat-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.opening-balance-card .stat-label {
    color: #475569;
    font-size: 12px;
    font-weight: 700;
}

.opening-subtitle {
    margin-top: 4px;
    color: #94a3b8;
    font-size: 10px;
}

/* Icon */

.opening-balance-card .opening-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #dbeafe !important;
    color: #2563eb !important;
    flex-shrink: 0;
}

.opening-icon svg {
    width: 19px;
    height: 19px;
}

/* Value */

.opening-balance-card .opening-value {
    position: relative;
    z-index: 1;
    margin-top: 18px;
    color: #2563eb !important;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.2;
}

.opening-balance-card .stat-footer {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 12px;
    color: #64748b;
    font-size: 10px;
}

.opening-indicator {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #3b82f6 !important;
}

/* Form */

.opening-balance-form {
    position: relative;
    z-index: 1;
    margin-top: 17px;
    padding-top: 14px;
    border-top: 1px solid #e5edf8;
}

.opening-balance-form label {
    display: block;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
}

.opening-input-group {
    display: flex;
    align-items: center;
    gap: 7px;
    width: 100%;
}

.opening-input-group .currency-symbol {
    color: #64748b;
    font-size: 13px;
    font-weight: 800;
}

.opening-input-group input {
    width: 100%;
    min-width: 0;
    height: 38px;
    padding: 0 10px;
    border: 1px solid #dbe3ed;
    border-radius: 8px;
    outline: none;
    background: #ffffff;
    color: #172033;
    font-size: 12px;
    font-weight: 600;
    transition: .2s;
}

.opening-input-group input:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .10);
}

.opening-input-group button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 75px;
    height: 38px;
    padding: 0 11px;
    border: none;
    border-radius: 8px;
    background: #15803d;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: .2s;
}

.opening-input-group button:hover {
    background: #166534;
    transform: translateY(-1px);
}

.opening-input-group button svg {
    width: 14px;
    height: 14px;
}

/* Validation Error */

.opening-error {
    display: flex;
    align-items: flex-start;
    gap: 5px;
    margin-top: 8px;
    color: #dc2626;
    font-size: 10px;
    line-height: 1.5;
}

.opening-error svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
}

/* Responsive */

@media (max-width: 480px) {
    .opening-balance-card .opening-value {
        font-size: 23px;
    }

    .opening-input-group button {
        min-width: 65px;
        padding: 0 8px;
    }
}
</style>
