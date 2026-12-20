@php
    $isEdit = isset($transaction) && $transaction->exists;
    $selectedType = old('type', $transaction->type ?? 'expense');
    $selectedCategory = old('category_id', $transaction->category_id ?? '');
    $selectedPaymentMethod = old('payment_method_id', $transaction->payment_method_id ?? '');
    $selectedCurrency = old('currency', $transaction->currency ?? 'USD');
    $selectedDate = old(
        'transaction_date',
        isset($transaction) && $transaction->transaction_date
            ? $transaction->transaction_date->format('Y-m-d')
            : now()->format('Y-m-d')
    );
@endphp

<div class="transaction-editor">
    @if ($errors->any())
        <div class="editor-alert" role="alert">
            <i data-lucide="alert-circle"></i>
            <div>
                <strong>Please check the information below.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="editor-layout">
        <div class="editor-main">
            <section class="editor-card">
                <div class="editor-card-heading">
                    <div class="heading-icon"><i data-lucide="receipt-text"></i></div>
                    <div>
                        <h3>Transaction details</h3>
                        <p>Enter the financial details for this transaction.</p>
                    </div>
                </div>

                <div class="field-block">
                    <label class="field-label">Transaction type <span>*</span></label>
                    <div class="type-picker">
                        <label class="type-option income-option {{ $selectedType === 'income' ? 'is-selected' : '' }}">
                            <input type="radio" name="type" value="income" {{ $selectedType === 'income' ? 'checked' : '' }} required>
                            <span class="type-option-icon"><i data-lucide="trending-up"></i></span>
                            <span class="type-option-copy">
                                <strong>Income</strong>
                                <small>Money received</small>
                            </span>
                            <span class="type-check"><i data-lucide="check"></i></span>
                        </label>

                        <label class="type-option expense-option {{ $selectedType === 'expense' ? 'is-selected' : '' }}">
                            <input type="radio" name="type" value="expense" {{ $selectedType === 'expense' ? 'checked' : '' }} required>
                            <span class="type-option-icon"><i data-lucide="trending-down"></i></span>
                            <span class="type-option-copy">
                                <strong>Expense</strong>
                                <small>Money spent</small>
                            </span>
                            <span class="type-check"><i data-lucide="check"></i></span>
                        </label>
                    </div>
                </div>

                <div class="editor-fields">
                    <div class="field-block">
                        <label for="category_id" class="field-label">Category <span>*</span></label>
                        <div class="input-wrap">
                            <i data-lucide="tag"></i>
                            <select id="category_id" name="category_id" class="editor-input" required>
                                <option value="">Select a category</option>
                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        data-type="{{ $category->type }}"
                                        {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('category_id') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block">
                        <label for="transaction_date" class="field-label">Transaction date <span>*</span></label>
                        <div class="input-wrap">
                            <i data-lucide="calendar-days"></i>
                            <input id="transaction_date" name="transaction_date" type="date" class="editor-input"
                                   value="{{ $selectedDate }}" required>
                        </div>
                        @error('transaction_date') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block">
                        <label for="amount" class="field-label">Amount <span>*</span></label>
                        <div class="amount-input-wrap">
                            <span class="amount-symbol" id="amountSymbol">{{ $selectedCurrency === 'KHR' ? '៛' : '$' }}</span>
                            <input id="amount" name="amount" type="number" min="0.01" step="0.01"
                                   class="amount-input" placeholder="0.00"
                                   value="{{ old('amount', $transaction->amount ?? '') }}" required>
                            <span class="amount-currency" id="amountCurrency">{{ $selectedCurrency }}</span>
                        </div>
                        @error('amount') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block">
                        <label for="currency" class="field-label">Currency <span>*</span></label>
                        <div class="input-wrap">
                            <i data-lucide="banknote"></i>
                            <select id="currency" name="currency" class="editor-input" required>
                                <option value="USD" {{ $selectedCurrency === 'USD' ? 'selected' : '' }}>USD — US Dollar ($)</option>
                                <option value="KHR" {{ $selectedCurrency === 'KHR' ? 'selected' : '' }}>KHR — Cambodian Riel (៛)</option>
                            </select>
                        </div>
                        <small class="field-hint">KHR will be converted using your saved exchange rate.</small>
                        @error('currency') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block field-full">
                        <label for="payment_method_id" class="field-label">Payment method <small>(optional)</small></label>
                        <div class="input-wrap">
                            <i data-lucide="credit-card"></i>
                            <select id="payment_method_id" name="payment_method_id" class="editor-input">
                                <option value="">Select a payment method</option>
                                @foreach ($paymentMethods as $method)
                                    <option value="{{ $method->id }}"
                                        {{ (string) $selectedPaymentMethod === (string) $method->id ? 'selected' : '' }}>
                                        {{ $method->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('payment_method_id') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block field-full">
                        <label for="description" class="field-label">Description <small>(optional)</small></label>
                        <div class="input-wrap textarea-wrap">
                            <i data-lucide="file-text"></i>
                            <textarea id="description" name="description" rows="3" maxlength="500"
                                      class="editor-input" placeholder="Add a note about this transaction...">{{ old('description', $transaction->description ?? '') }}</textarea>
                        </div>
                        @error('description') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block field-full">
                        <label for="reference_number" class="field-label">Reference number <small>(optional)</small></label>
                        <div class="input-wrap">
                            <i data-lucide="hash"></i>
                            <input id="reference_number" name="reference_number" type="text" maxlength="100"
                                   class="editor-input" placeholder="Enter receipt or transaction reference"
                                   value="{{ old('reference_number', $transaction->reference_number ?? '') }}">
                        </div>
                        @error('reference_number') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="field-block field-full">
                        <label for="attachment" class="field-label">Receipt or attachment <small>(optional)</small></label>
                        <label class="upload-zone" for="attachment">
                            <input id="attachment" name="attachment" type="file" accept=".jpg,.jpeg,.png,.pdf">
                            <span class="upload-icon"><i data-lucide="cloud-upload"></i></span>
                            <span class="upload-copy">
                                <strong>Click to upload a receipt</strong>
                                <small>JPG, PNG or PDF · Maximum file size 5 MB</small>
                                <em id="selectedFileName">No file selected</em>
                            </span>
                            <span class="upload-browse">Browse files</span>
                        </label>
                        @if ($isEdit && $transaction->attachment_path)
                            <div class="existing-file">
                                <i data-lucide="paperclip"></i>
                                <span>Existing attachment</span>
                                <a href="{{ asset('storage/' . $transaction->attachment_path) }}" target="_blank" rel="noopener">View file</a>
                            </div>
                        @endif
                        @error('attachment') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </div>
            </section>

            <div class="editor-actions">
                <a href="{{ route('admin.finance.transactions.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-save">
                    <i data-lucide="check-circle-2"></i>
                    {{ $isEdit ? 'Update Transaction' : 'Save Transaction' }}
                </button>
            </div>
        </div>

        <aside class="editor-side">
            <section class="preview-card" id="transactionPreview">
                <div class="preview-top">
                    <span class="preview-label">TRANSACTION PREVIEW</span>
                    <span class="preview-status"><span></span> Draft</span>
                </div>
                <div class="preview-icon" id="previewIcon"><i data-lucide="arrow-up-right"></i></div>
                <div class="preview-type" id="previewType">Expense</div>
                <div class="preview-amount" id="previewAmount">$0.00</div>
                <div class="preview-divider"></div>
                <div class="preview-row">
                    <span>Category</span>
                    <strong id="previewCategory">Not selected</strong>
                </div>
                <div class="preview-row">
                    <span>Date</span>
                    <strong id="previewDate">{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</strong>
                </div>
                <div class="preview-row">
                    <span>Payment</span>
                    <strong id="previewPayment">Not selected</strong>
                </div>
                <div class="preview-note">
                    <i data-lucide="shield-check"></i>
                    <span>Your transaction is saved securely to your personal finance account.</span>
                </div>
            </section>

            <section class="help-card">
                <div class="help-card-icon"><i data-lucide="lightbulb"></i></div>
                <h4>Quick tip</h4>
                <p>Keep your receipts and add a short description. It makes monthly reports and expense tracking easier.</p>
            </section>
        </aside>
    </div>
</div>

@push('styles')
<style>
.transaction-editor{--ed-green:#16a34a;--ed-green-dark:#15803d;--ed-red:#dc2626;--ed-ink:#172033;--ed-muted:#8993a3;--ed-border:#e9edf1;color:var(--ed-ink)}
.editor-alert{display:flex;gap:12px;padding:15px 17px;margin-bottom:18px;border:1px solid #fecaca;border-radius:13px;background:#fff7f7;color:#991b1b;font-size:12px}
.editor-alert svg{width:19px;flex-shrink:0}.editor-alert ul{margin:6px 0 0;padding-left:17px}
.editor-layout{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start}
.editor-main{min-width:0}.editor-card,.preview-card,.help-card{background:#fff;border:1px solid var(--ed-border);border-radius:17px;box-shadow:0 5px 20px rgba(15,23,42,.035)}
.editor-card{padding:25px}.editor-card-heading{display:flex;align-items:center;gap:13px;padding-bottom:21px;margin-bottom:22px;border-bottom:1px solid #f0f2f4}
.heading-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:13px;background:#ecfdf3;color:var(--ed-green)}.heading-icon svg{width:20px}
.editor-card-heading h3{margin:0;font-size:15px;font-weight:800}.editor-card-heading p{margin:5px 0 0;color:var(--ed-muted);font-size:11px}
.field-block{min-width:0}.field-label{display:block;margin-bottom:9px;color:#475569;font-size:11px;font-weight:700}.field-label span{color:var(--ed-red)}.field-label small{color:#9aa4b2;font-weight:500}
.type-picker{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:24px}.type-option{position:relative;display:flex;align-items:center;gap:12px;min-height:72px;padding:13px 15px;border:1px solid var(--ed-border);border-radius:13px;cursor:pointer;transition:.2s;background:#fff}.type-option input{position:absolute;opacity:0;pointer-events:none}.type-option-icon{width:39px;height:39px;display:grid;place-items:center;border-radius:11px;background:#f1f5f9;color:#64748b}.type-option-icon svg{width:19px}.type-option-copy{display:flex;flex-direction:column;gap:4px}.type-option-copy strong{font-size:12px}.type-option-copy small{font-size:10px;color:#94a3b8}.type-check{margin-left:auto;display:none;color:inherit}.type-check svg{width:17px}.income-option.is-selected{border-color:#86efac;background:#f0fdf4;color:#15803d;box-shadow:0 0 0 3px rgba(22,163,74,.06)}.income-option.is-selected .type-option-icon{background:#dcfce7;color:#15803d}.expense-option.is-selected{border-color:#fca5a5;background:#fff7f7;color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.05)}.expense-option.is-selected .type-option-icon{background:#fee2e2;color:#dc2626}.type-option.is-selected .type-check{display:block}
.editor-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 16px}.field-full{grid-column:1/-1}.input-wrap{position:relative}.input-wrap>svg{position:absolute;left:13px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:#9aa4b2;pointer-events:none}.editor-input{display:block;width:100%;min-height:45px;padding:11px 13px 11px 40px;border:1px solid #e5e9ee;border-radius:10px;background:#fff;color:#334155;font:inherit;font-size:12px;outline:none;transition:border-color .2s,box-shadow .2s}.editor-input:focus,.amount-input:focus{border-color:#86efac;box-shadow:0 0 0 3px rgba(22,163,74,.09)}select.editor-input{appearance:auto;cursor:pointer}textarea.editor-input{min-height:90px;resize:vertical;line-height:1.6}.textarea-wrap>svg{top:17px;transform:none}.field-hint{display:block;margin-top:7px;color:#a0aaba;font-size:10px}.field-error{display:block;margin-top:6px;color:#dc2626;font-size:10px}
.amount-input-wrap{display:flex;align-items:center;min-height:49px;padding:0 13px;border:1px solid #e5e9ee;border-radius:10px;background:#fff;transition:.2s}.amount-input-wrap:focus-within{border-color:#86efac;box-shadow:0 0 0 3px rgba(22,163,74,.09)}.amount-symbol{font-size:17px;font-weight:800;color:#64748b}.amount-input{width:100%;min-width:0;padding:10px;border:0;outline:0;background:transparent;color:#172033;font-size:19px;font-weight:800}.amount-input::placeholder{color:#cbd5e1}.amount-currency{padding:5px 8px;border-radius:6px;background:#f1f5f9;color:#64748b;font-size:10px;font-weight:800}
.upload-zone{display:flex;align-items:center;gap:14px;min-height:94px;padding:16px;border:1px dashed #cbd5e1;border-radius:12px;background:#fbfcfd;cursor:pointer;transition:.2s}.upload-zone:hover{border-color:#86efac;background:#f7fdf8}.upload-zone input{display:none}.upload-icon{width:42px;height:42px;display:grid;place-items:center;flex-shrink:0;border-radius:12px;background:#ecfdf3;color:var(--ed-green)}.upload-icon svg{width:20px}.upload-copy{display:flex;flex:1;flex-direction:column;gap:5px;min-width:0}.upload-copy strong{font-size:11px;color:#334155}.upload-copy small{font-size:10px;color:#94a3b8}.upload-copy em{font-size:10px;color:#15803d;font-style:normal;overflow-wrap:anywhere}.upload-browse{padding:8px 11px;border:1px solid #e2e8f0;border-radius:8px;background:#fff;color:#475569;font-size:10px;font-weight:700;white-space:nowrap}.existing-file{display:flex;align-items:center;gap:8px;margin-top:10px;color:#64748b;font-size:10px}.existing-file svg{width:14px}.existing-file a{margin-left:auto;color:#15803d;font-weight:700;text-decoration:none}
.editor-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}.btn-cancel,.btn-save{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:43px;padding:0 17px;border-radius:10px;font-size:11px;font-weight:700;text-decoration:none;transition:.2s}.btn-cancel{border:1px solid #e2e8f0;background:#fff;color:#64748b}.btn-cancel:hover{background:#f8fafc;color:#334155}.btn-save{border:1px solid var(--ed-green);background:var(--ed-green);color:#fff;cursor:pointer;box-shadow:0 4px 10px rgba(22,163,74,.15)}.btn-save:hover{background:var(--ed-green-dark);transform:translateY(-1px)}.btn-save svg{width:15px}
.editor-side{display:grid;gap:15px}.preview-card{padding:20px;background:linear-gradient(155deg,#fff 0%,#fbfefc 100%)}.preview-top{display:flex;justify-content:space-between;align-items:center;gap:8px}.preview-label{font-size:9px;letter-spacing:1px;font-weight:800;color:#94a3b8}.preview-status{display:flex;align-items:center;gap:5px;font-size:9px;color:#94a3b8}.preview-status span{width:6px;height:6px;border-radius:50%;background:#f59e0b}.preview-icon{width:47px;height:47px;display:grid;place-items:center;margin-top:25px;border-radius:14px;background:#fee2e2;color:#dc2626}.preview-icon svg{width:22px}.preview-type{margin-top:13px;color:#64748b;font-size:11px;font-weight:700}.preview-amount{margin-top:5px;color:#172033;font-size:29px;letter-spacing:-1px;font-weight:800;overflow-wrap:anywhere}.preview-divider{height:1px;margin:20px 0;background:#edf1f3}.preview-row{display:flex;justify-content:space-between;gap:10px;margin:13px 0;font-size:10px}.preview-row span{color:#94a3b8}.preview-row strong{max-width:60%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#475569;text-align:right}.preview-note{display:flex;gap:8px;margin-top:20px;padding:11px;border-radius:9px;background:#f0fdf4;color:#64816e;font-size:9px;line-height:1.6}.preview-note svg{width:15px;flex-shrink:0;color:#16a34a}.help-card{padding:18px}.help-card-icon{width:34px;height:34px;display:grid;place-items:center;border-radius:10px;background:#fffbeb;color:#d97706}.help-card-icon svg{width:17px}.help-card h4{margin:12px 0 6px;font-size:12px;font-weight:800}.help-card p{margin:0;color:#8a95a5;font-size:10px;line-height:1.7}
@media(max-width:1050px){.editor-layout{grid-template-columns:minmax(0,1fr) 260px}.editor-card{padding:20px}}
@media(max-width:850px){.editor-layout{grid-template-columns:1fr}.editor-side{grid-template-columns:1fr 1fr}.preview-card{order:0}.help-card{align-self:start}}
@media(max-width:600px){.editor-card{padding:16px;border-radius:14px}.editor-fields{grid-template-columns:1fr;gap:16px}.field-full{grid-column:auto}.type-picker{gap:8px}.type-option{gap:8px;padding:11px;min-height:68px}.type-option-icon{width:33px;height:33px}.type-option-copy strong{font-size:11px}.type-option-copy small{font-size:9px}.editor-side{grid-template-columns:1fr}.editor-actions{position:sticky;bottom:10px;z-index:5;padding:10px;border:1px solid #e9edf1;border-radius:13px;background:rgba(255,255,255,.94);backdrop-filter:blur(10px)}.btn-cancel,.btn-save{flex:1;padding:0 10px}.upload-zone{gap:10px;padding:12px}.upload-browse{display:none}.preview-amount{font-size:26px}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const categorySelect = document.getElementById('category_id');
    const amountInput = document.getElementById('amount');
    const currencySelect = document.getElementById('currency');
    const dateInput = document.getElementById('transaction_date');
    const paymentSelect = document.getElementById('payment_method_id');
    const fileInput = document.getElementById('attachment');

    const previewType = document.getElementById('previewType');
    const previewAmount = document.getElementById('previewAmount');
    const previewCategory = document.getElementById('previewCategory');
    const previewDate = document.getElementById('previewDate');
    const previewPayment = document.getElementById('previewPayment');
    const previewIcon = document.getElementById('previewIcon');
    const amountSymbol = document.getElementById('amountSymbol');
    const amountCurrency = document.getElementById('amountCurrency');

    function currentType() {
        return document.querySelector('input[name="type"]:checked')?.value || 'expense';
    }

    function filterCategories(resetInvalid = false) {
        const type = currentType();
        let selectedStillValid = false;

        [...categorySelect.options].forEach((option, index) => {
            if (index === 0) return;
            const matches = option.dataset.type === type;
            option.hidden = !matches;
            option.disabled = !matches;
            if (matches && option.value === categorySelect.value) selectedStillValid = true;
        });

        if (resetInvalid && !selectedStillValid) categorySelect.value = '';
        document.querySelectorAll('.type-option').forEach(label => {
            const input = label.querySelector('input');
            label.classList.toggle('is-selected', input.checked);
        });
        updatePreview();
    }

    function formatAmount() {
        const currency = currencySelect.value;
        const symbol = currency === 'KHR' ? '៛' : '$';
        amountSymbol.textContent = symbol;
        amountCurrency.textContent = currency;
        const amount = Number(amountInput.value || 0);
        previewAmount.textContent = (currentType() === 'income' ? '+' : '−') +
            symbol + amount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        previewAmount.style.color = currentType() === 'income' ? '#16a34a' : '#172033';
    }

    function updatePreview() {
        const type = currentType();
        previewType.textContent = type === 'income' ? 'Income' : 'Expense';
        previewIcon.innerHTML = type === 'income'
            ? '<i data-lucide="arrow-down-left"></i>'
            : '<i data-lucide="arrow-up-right"></i>';
        previewIcon.style.background = type === 'income' ? '#dcfce7' : '#fee2e2';
        previewIcon.style.color = type === 'income' ? '#15803d' : '#dc2626';

        const categoryOption = categorySelect.options[categorySelect.selectedIndex];
        previewCategory.textContent = categoryOption && categoryOption.value ? categoryOption.text : 'Not selected';

        const paymentOption = paymentSelect.options[paymentSelect.selectedIndex];
        previewPayment.textContent = paymentOption && paymentOption.value ? paymentOption.text : 'Not selected';

        if (dateInput.value) {
            const date = new Date(dateInput.value + 'T00:00:00');
            previewDate.textContent = date.toLocaleDateString('en-GB', {day:'2-digit', month:'short', year:'numeric'});
        } else {
            previewDate.textContent = 'Not selected';
        }
        formatAmount();
        if (window.lucide) window.lucide.createIcons();
    }

    typeInputs.forEach(input => input.addEventListener('change', () => filterCategories(true)));
    [categorySelect, amountInput, currencySelect, dateInput, paymentSelect].forEach(input => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
    });

    fileInput?.addEventListener('change', function () {
        const fileName = this.files?.[0]?.name || 'No file selected';
        document.getElementById('selectedFileName').textContent = fileName;
    });

    filterCategories(false);
    updatePreview();
    if (window.lucide) window.lucide.createIcons();
});
</script>
@endpush
