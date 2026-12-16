@extends('layouts.admin')

@section('title', 'Wedding Check-in')

@push('styles')
<style>
    .ci-page {
        width: 100%;
        max-width: 100%;
        color: #29251f;
        min-width: 0;
    }

    .ci-page *,
    .ci-page *::before,
    .ci-page *::after {
        box-sizing: border-box;
    }

    .ci-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .ci-header h1 {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.3;
    }

    .ci-subtitle {
        color: #78716c;
        font-size: 13px;
        margin-top: 6px;
    }

    .ci-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .ci-stat,
    .ci-panel {
        background: #fff;
        border: 1px solid #eee8df;
        border-radius: 16px;
        padding: 20px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(41, 37, 31, .025);
    }

    .ci-stat-label {
        color: #78716c;
        font-size: 12px;
    }

    .ci-stat-value {
        font-size: 28px;
        font-weight: 800;
        margin-top: 10px;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .ci-stat-note {
        font-size: 11px;
        color: #a8a29e;
        margin-top: 5px;
    }

    .ci-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
        align-items: start;
        gap: 18px;
        margin-bottom: 20px;
        min-width: 0;
    }

    .ci-panel h2 {
        font-size: 17px;
        margin: 0 0 15px;
        font-weight: 800;
    }

    .ci-muted {
        color: #78716c;
        font-size: 12px;
        line-height: 1.6;
    }

    .ci-scanner-box {
        background: #faf8f4;
        border: 1px dashed #d6c5a7;
        border-radius: 13px;
        padding: 14px;
    }

    #ci-reader {
        width: 100%;
        min-height: 0;
        overflow: hidden;
        border-radius: 10px;
        background: #171717;
    }

    #ci-reader video {
        display: block;
        width: 100% !important;
        max-width: 100%;
        border-radius: 10px;
        object-fit: cover;
    }

    #ci-reader img {
        max-width: 100%;
    }

    #ci-reader__dashboard_section_csr button,
    #ci-reader button {
        border-radius: 7px;
    }

    .ci-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 12px;
    }

    .ci-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        border: 0;
        border-radius: 9px;
        padding: 11px 16px;
        font-weight: 700;
        cursor: pointer;
        font-size: 13px;
        line-height: 1.3;
        transition: background .2s ease, transform .2s ease, opacity .2s ease;
    }

    .ci-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ci-btn-gold {
        background: #b7791f;
        color: #fff;
    }

    .ci-btn-gold:hover:not(:disabled) {
        background: #986316;
        color: #fff;
    }

    .ci-btn-light {
        background: #f5eee3;
        color: #6b4b1c;
    }

    .ci-btn-light:hover:not(:disabled) {
        background: #eee2cf;
        color: #6b4b1c;
    }

    .ci-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
        transform: none;
    }

    .ci-search {
        display: flex;
        gap: 9px;
        margin-bottom: 15px;
    }

    .ci-search input {
        flex: 1;
        min-width: 0;
        width: 100%;
        border: 1px solid #e7e1d8;
        border-radius: 10px;
        padding: 12px 13px;
        font-size: 13px;
        background: #fff;
    }

    .ci-search input:focus {
        outline: 2px solid #e9d2a9;
        border-color: #b7791f;
    }

    .ci-guest-list {
        display: grid;
        gap: 10px;
        min-width: 0;
    }

    .ci-guest {
        border: 1px solid #eee8df;
        border-radius: 12px;
        padding: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ci-guest > div {
        min-width: 0;
    }

    .ci-guest-name {
        font-weight: 800;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .ci-guest-meta {
        color: #78716c;
        font-size: 11px;
        margin-top: 5px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .ci-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ci-status-done {
        color: #166534;
        background: #dcfce7;
    }

    .ci-status-wait {
        color: #92400e;
        background: #fef3c7;
    }

    .ci-status-no {
        color: #991b1b;
        background: #fee2e2;
    }

    .ci-check-btn {
        margin-top: 8px;
    }

    .ci-result {
        display: none;
        margin-top: 14px;
        border: 1px solid #ead9bb;
        border-radius: 13px;
        padding: 15px;
        background: #fff;
    }

    .ci-result h3 {
        margin: 0 0 8px;
        font-size: 17px;
        overflow-wrap: anywhere;
    }

    .ci-result p {
        margin: 5px 0;
        font-size: 12px;
        color: #57534e;
    }

    .ci-message {
        margin: 12px 0;
        padding: 11px 13px;
        border-radius: 9px;
        font-size: 13px;
        line-height: 1.5;
        display: none;
        overflow-wrap: anywhere;
    }

    .ci-message.error {
        display: block;
        background: #fee2e2;
        color: #991b1b;
    }

    .ci-message.success {
        display: block;
        background: #dcfce7;
        color: #166534;
    }

    .ci-history {
        display: grid;
        gap: 10px;
    }

    .ci-history-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #f0ece6;
        padding: 10px 0;
        font-size: 12px;
    }

    .ci-history-row:last-child {
        border-bottom: 0;
    }

    .ci-history-row > div {
        min-width: 0;
    }

    .ci-pagination {
        margin-top: 16px;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .ci-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        min-width: 0;
    }

    /* Laravel Tailwind pagination renders SVG arrows.
       Explicit dimensions prevent oversized arrows in the page. */
    .ci-pagination svg {
        display: inline-block !important;
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        vertical-align: middle;
    }

    .ci-pagination a,
    .ci-pagination span {
        font-size: 12px;
        line-height: 1.4;
    }

    .ci-pagination nav > div {
        max-width: 100%;
    }

    .ci-pagination p {
        margin: 0;
        font-size: 12px;
        color: #78716c;
    }

    .ci-pagination a:focus-visible,
    .ci-btn:focus-visible {
        outline: 2px solid #b7791f;
        outline-offset: 2px;
    }

    @media (max-width: 1100px) {
        .ci-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 900px) {
        .ci-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .ci-header {
            align-items: flex-start;
        }

        .ci-header h1 {
            font-size: 22px;
        }

        .ci-stat {
            padding: 15px;
        }

        .ci-stat-value {
            font-size: 23px;
        }

        .ci-panel {
            padding: 15px;
        }

        .ci-search {
            flex-direction: column;
        }

        .ci-search .ci-btn {
            width: 100%;
        }

        .ci-guest {
            align-items: flex-start;
            flex-direction: column;
        }

        .ci-guest > div:last-child {
            width: 100%;
        }

        .ci-guest .ci-btn {
            width: 100%;
        }

        .ci-history-row {
            align-items: flex-start;
            flex-direction: column;
        }

        .ci-history-row > div:last-child {
            text-align: left !important;
        }

        .ci-actions .ci-btn {
            flex: 1 1 auto;
        }

        .ci-pagination nav {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<div class="ci-page">
    <div class="ci-header">
        <div>
            <h1>💍 Wedding Check-in</h1>
            <div class="ci-subtitle">Guest attendance, QR scanning and check-in management</div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="ci-btn ci-btn-light" style="text-decoration:none;">
            ← Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="ci-message success" style="display:block;">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="ci-message error" style="display:block;">{{ session('error') }}</div>
    @endif

    <div class="ci-stats">
        <div class="ci-stat">
            <div class="ci-stat-label">Confirmed RSVP Records</div>
            <div class="ci-stat-value">{{ number_format($stats['confirmed'] ?? 0) }}</div>
            <div class="ci-stat-note">Confirmed guest registrations</div>
        </div>

        <div class="ci-stat">
            <div class="ci-stat-label">Checked-in Records</div>
            <div class="ci-stat-value">{{ number_format($stats['checked_in'] ?? 0) }}</div>
            <div class="ci-stat-note">Successfully checked in</div>
        </div>

        <div class="ci-stat">
            <div class="ci-stat-label">Remaining Records</div>
            <div class="ci-stat-value">{{ number_format($stats['not_checked_in'] ?? 0) }}</div>
            <div class="ci-stat-note">Waiting for check-in</div>
        </div>

        <div class="ci-stat">
            <div class="ci-stat-label">Checked-in People</div>
            <div class="ci-stat-value">{{ number_format($stats['checked_in_people'] ?? 0) }}</div>
            <div class="ci-stat-note">Total people in checked-in groups</div>
        </div>
    </div>

    <div class="ci-main-grid">
        <section class="ci-panel">
            <h2>📷 QR Code Scanner</h2>
            <p class="ci-muted">Scan an invitation QR code using your computer webcam or mobile camera.</p>

            <div class="ci-scanner-box">
                <div id="ci-reader"></div>

                <div class="ci-actions">
                    <button type="button" class="ci-btn ci-btn-gold" id="ci-start">
                        Start Camera
                    </button>
                    <button type="button" class="ci-btn ci-btn-light" id="ci-stop" disabled>
                        Stop Camera
                    </button>
                </div>

                <p class="ci-muted" style="margin:12px 0 0;">
                    Camera permission is requested only when you press Start Camera.
                    Use HTTPS when deployed; localhost is supported for local testing.
                </p>
            </div>

            <div id="ci-scan-message" class="ci-message" role="status" aria-live="polite"></div>

            <div id="ci-scan-result" class="ci-result">
                <h3 id="ci-result-name"></h3>
                <p id="ci-result-code"></p>
                <p id="ci-result-phone"></p>
                <p id="ci-result-count"></p>
                <p id="ci-result-table"></p>
                <p id="ci-result-status"></p>

                <button type="button" class="ci-btn ci-btn-gold" id="ci-confirm-checkin">
                    Confirm Check-in
                </button>
            </div>
        </section>

        <section class="ci-panel">
            <h2>🔎 Find Guest</h2>
            <p class="ci-muted">Search by guest name, phone number or invitation code.</p>

            <form method="GET" action="{{ route('admin.check-in.index') }}" class="ci-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Name / Phone / WED-XXXXXXXX"
                    aria-label="Search guests"
                >
                <button class="ci-btn ci-btn-gold" type="submit">Search</button>
            </form>

            <div class="ci-guest-list">
                @forelse($guests as $guest)
                    <div class="ci-guest">
                        <div>
                            <div class="ci-guest-name">{{ $guest->full_name }}</div>

                            <div class="ci-guest-meta">
                                {{ $guest->invitation_code ?: 'No invitation code' }}
                                · {{ $guest->phone ?: 'No phone' }}<br>
                                Guests: {{ $guest->guest_count }}
                                · Table: {{ $guest->table_number ?: 'Not assigned' }}
                            </div>

                            <div style="margin-top:8px;">
                                @if($guest->checked_in_at)
                                    <span class="ci-status ci-status-done">Checked In</span>
                                @elseif($guest->rsvp_status === 'confirmed')
                                    <span class="ci-status ci-status-wait">Confirmed · Not Checked In</span>
                                @else
                                    <span class="ci-status ci-status-no">{{ ucfirst($guest->rsvp_status ?? 'pending') }}</span>
                                @endif
                            </div>
                        </div>

                        <div>
                            @if($guest->checked_in_at)
                                <span class="ci-muted">
                                    {{ $guest->checked_in_at->format('d M, h:i A') }}
                                </span>
                            @elseif($guest->rsvp_status === 'confirmed')
                                <form
                                    method="POST"
                                    action="{{ route('admin.check-in.store', $guest) }}"
                                    onsubmit="return confirm('Confirm check-in for this guest?')"
                                >
                                    @csrf
                                    <button class="ci-btn ci-btn-gold ci-check-btn" type="submit">
                                        ✓ Check In
                                    </button>
                                </form>
                            @else
                                <span class="ci-muted">Not eligible</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="ci-muted">No guests found.</p>
                @endforelse
            </div>

            <div class="ci-pagination">
                {{ $guests->appends(request()->query())->links() }}
            </div>
        </section>
    </div>

    <section class="ci-panel">
        <h2>🕒 Recent Check-in History</h2>

        <div class="ci-history">
            @forelse($history as $item)
                <div class="ci-history-row">
                    <div>
                        <strong>{{ $item->full_name }}</strong>
                        <div class="ci-muted">
                            {{ $item->invitation_code ?: 'No invitation code' }}
                            · {{ $item->guest_count }} guest(s)
                        </div>
                    </div>

                    <div style="text-align:right;">
                        <span class="ci-status ci-status-done">Checked In</span>
                        <div class="ci-muted" style="margin-top:5px;">
                            {{ optional($item->checked_in_at)->format('d M Y, h:i A') }}
                        </div>
                    </div>
                </div>
            @empty
                <p class="ci-muted">No check-in history yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = csrfMeta ? csrfMeta.getAttribute('content') : null;

    const readerId = 'ci-reader';
    const startButton = document.getElementById('ci-start');
    const stopButton = document.getElementById('ci-stop');
    const resultBox = document.getElementById('ci-scan-result');
    const messageBox = document.getElementById('ci-scan-message');
    const checkinButton = document.getElementById('ci-confirm-checkin');

    if (!startButton || !stopButton || !resultBox || !messageBox || !checkinButton) {
        console.error('Wedding check-in elements could not be found.');
        return;
    }

    let scanner = null;
    let currentGuest = null;
    let processing = false;
    let scanHandled = false;

    function showMessage(message, type) {
        messageBox.textContent = message || '';
        messageBox.className = 'ci-message ' + (type || '');
    }

    function setScannerButtons(isRunning) {
        startButton.disabled = isRunning;
        stopButton.disabled = !isRunning;
    }

    function setGuest(guest) {
        if (!guest) {
            showMessage('Guest information was not returned by the server.', 'error');
            return;
        }

        currentGuest = guest;
        resultBox.style.display = 'block';

        document.getElementById('ci-result-name').textContent = guest.full_name || 'Unknown guest';
        document.getElementById('ci-result-code').textContent =
            'Invitation: ' + (guest.invitation_code || 'N/A');
        document.getElementById('ci-result-phone').textContent =
            'Phone: ' + (guest.phone || 'N/A');
        document.getElementById('ci-result-count').textContent =
            'Guest count: ' + (guest.guest_count ?? 0);
        document.getElementById('ci-result-table').textContent =
            'Table: ' + (guest.table_number || 'Not assigned');

        const alreadyCheckedIn = Boolean(guest.checked_in_at);

        document.getElementById('ci-result-status').textContent =
            'RSVP: ' + (guest.rsvp_status || 'unknown') + ' · ' +
            (alreadyCheckedIn ? 'Already checked in' : 'Not checked in');

        const eligible = guest.rsvp_status === 'confirmed' && !alreadyCheckedIn;

        checkinButton.style.display = eligible ? 'inline-flex' : 'none';
        checkinButton.disabled = !eligible;

        if (alreadyCheckedIn) {
            showMessage('This guest has already checked in.', 'success');
        } else if (guest.rsvp_status !== 'confirmed') {
            showMessage('Only confirmed guests can check in.', 'error');
        } else {
            showMessage('Guest found. Please verify details before check-in.', 'success');
        }
    }

    async function readJsonResponse(response) {
        const contentType = response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            throw new Error(
                response.status === 419
                    ? 'Your session has expired. Please refresh the page and try again.'
                    : 'The server returned an unexpected response. Please refresh and try again.'
            );
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Request failed. Please try again.');
        }

        return data;
    }

    async function lookupGuest(payload) {
        if (processing) return;

        if (!csrf) {
            showMessage('CSRF token is missing. Please refresh the page.', 'error');
            return;
        }

        processing = true;

        try {
            const response = await fetch(@json(route('admin.check-in.lookup', [], false)), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ payload: payload })
            });

            const data = await readJsonResponse(response);
            setGuest(data.guest);
        } catch (error) {
            showMessage(error.message || 'Unable to find this guest.', 'error');
        } finally {
            processing = false;
        }
    }

    async function stopScanner() {
        if (scanner && scanner.isScanning) {
            try {
                await scanner.stop();
            } catch (error) {
                console.warn('Could not stop QR scanner cleanly:', error);
            }
        }

        setScannerButtons(false);
    }

    startButton.addEventListener('click', async function () {
        if (typeof Html5Qrcode === 'undefined') {
            showMessage('QR scanner library could not load. Check your internet connection.', 'error');
            return;
        }

        if (!window.isSecureContext) {
            showMessage('Camera access requires HTTPS or localhost.', 'error');
            return;
        }

        startButton.disabled = true;
        showMessage('Starting camera...', 'success');

        try {
            if (!scanner) {
                scanner = new Html5Qrcode(readerId);
            }

            scanHandled = false;

            await scanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: function (viewfinderWidth, viewfinderHeight) {
                        const side = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.7);
                        return { width: Math.min(side, 280), height: Math.min(side, 280) };
                    },
                    aspectRatio: 1
                },
                async function (decodedText) {
                    if (scanHandled || processing) return;

                    scanHandled = true;
                    showMessage('QR code detected. Looking up guest...', 'success');

                    await stopScanner();
                    await lookupGuest(decodedText);
                },
                function () {
                    // Ignore normal frame-by-frame scan misses.
                }
            );

            setScannerButtons(true);
            showMessage('Camera is running. Point it at the invitation QR code.', 'success');
        } catch (error) {
            setScannerButtons(false);
            showMessage(
                'Unable to start camera. Please allow camera access and make sure no other app is using it.',
                'error'
            );
            console.error('QR scanner start error:', error);
        }
    });

    stopButton.addEventListener('click', async function () {
        await stopScanner();
        showMessage('Camera stopped.', 'success');
    });

    checkinButton.addEventListener('click', async function () {
        if (!currentGuest || !currentGuest.id || processing) return;

        if (!csrf) {
            showMessage('CSRF token is missing. Please refresh the page.', 'error');
            return;
        }

        if (currentGuest.rsvp_status !== 'confirmed' || currentGuest.checked_in_at) {
            showMessage('This guest is not eligible for check-in.', 'error');
            checkinButton.style.display = 'none';
            return;
        }

        if (!confirm('Confirm check-in for ' + (currentGuest.full_name || 'this guest') + '?')) {
            return;
        }

        processing = true;
        checkinButton.disabled = true;

        try {
            const response = await fetch(
                '/admin/check-in/' + encodeURIComponent(currentGuest.id),
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const data = await readJsonResponse(response);

            if (data.guest) {
                setGuest(data.guest);
            }

            showMessage(
                data.message || 'Check-in request completed.',
                data.status === 'checked_in' || data.status === 'already_checked_in'
                    ? 'success'
                    : 'error'
            );

            if (data.status === 'checked_in') {
                // Refresh the page so statistics, guest list and recent history stay accurate.
                window.setTimeout(function () {
                    window.location.reload();
                }, 900);
            }
        } catch (error) {
            showMessage(error.message || 'Check-in failed. Please try again.', 'error');
        } finally {
            processing = false;

            if (currentGuest && currentGuest.rsvp_status === 'confirmed' && !currentGuest.checked_in_at) {
                checkinButton.disabled = false;
            }
        }
    });

    window.addEventListener('beforeunload', function () {
        if (scanner && scanner.isScanning) {
            scanner.stop().catch(function () {});
        }
    });
});
</script>
@endpush
