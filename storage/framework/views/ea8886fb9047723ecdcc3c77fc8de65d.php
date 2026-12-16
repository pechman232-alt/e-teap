<?php $__env->startSection('title', 'Wedding Check-in'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .ci-page { color:#29251f; }
    .ci-header { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px; flex-wrap:wrap; }
    .ci-header h1 { margin:0; font-size:26px; font-weight:800; }
    .ci-subtitle { color:#78716c; font-size:13px; margin-top:6px; }
    .ci-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:15px; margin-bottom:22px; }
    .ci-stat,.ci-panel { background:#fff; border:1px solid #eee8df; border-radius:16px; padding:20px; min-width:0; }
    .ci-stat-label { color:#78716c; font-size:12px; }
    .ci-stat-value { font-size:28px; font-weight:800; margin-top:10px; }
    .ci-stat-note { font-size:11px; color:#a8a29e; margin-top:5px; }
    .ci-main-grid { display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr); gap:18px; margin-bottom:20px; }
    .ci-panel h2 { font-size:17px; margin:0 0 15px; font-weight:800; }
    .ci-muted { color:#78716c; font-size:12px; }
    .ci-scanner-box { background:#faf8f4; border:1px dashed #d6c5a7; border-radius:13px; padding:14px; }
    #ci-reader { width:100%; overflow:hidden; border-radius:10px; background:#171717; }
    #ci-reader video { border-radius:10px; }
    .ci-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:12px; }
    .ci-btn { border:0; border-radius:9px; padding:11px 16px; font-weight:700; cursor:pointer; font-size:13px; }
    .ci-btn-gold { background:#b7791f; color:#fff; }
    .ci-btn-light { background:#f5eee3; color:#6b4b1c; }
    .ci-btn:disabled { opacity:.5; cursor:not-allowed; }
    .ci-search { display:flex; gap:9px; margin-bottom:15px; }
    .ci-search input { flex:1; min-width:0; border:1px solid #e7e1d8; border-radius:10px; padding:12px 13px; font-size:13px; }
    .ci-search input:focus { outline:2px solid #e9d2a9; border-color:#b7791f; }
    .ci-guest-list { display:grid; gap:10px; }
    .ci-guest { border:1px solid #eee8df; border-radius:12px; padding:14px; display:flex; justify-content:space-between; align-items:center; gap:12px; }
    .ci-guest-name { font-weight:800; font-size:14px; }
    .ci-guest-meta { color:#78716c; font-size:11px; margin-top:5px; line-height:1.6; }
    .ci-status { display:inline-block; padding:5px 9px; border-radius:20px; font-size:10px; font-weight:800; white-space:nowrap; }
    .ci-status-done { color:#166534; background:#dcfce7; }
    .ci-status-wait { color:#92400e; background:#fef3c7; }
    .ci-status-no { color:#991b1b; background:#fee2e2; }
    .ci-check-btn { margin-top:8px; }
    .ci-result { display:none; margin-top:14px; border:1px solid #ead9bb; border-radius:13px; padding:15px; background:#fff; }
    .ci-result h3 { margin:0 0 8px; font-size:17px; }
    .ci-result p { margin:5px 0; font-size:12px; color:#57534e; }
    .ci-message { margin:12px 0; padding:11px 13px; border-radius:9px; font-size:13px; display:none; }
    .ci-message.error { display:block; background:#fee2e2; color:#991b1b; }
    .ci-message.success { display:block; background:#dcfce7; color:#166534; }
    .ci-history { display:grid; gap:10px; }
    .ci-history-row { display:flex; justify-content:space-between; gap:12px; border-bottom:1px solid #f0ece6; padding:10px 0; font-size:12px; }
    .ci-history-row:last-child { border-bottom:0; }
    .ci-pagination { margin-top:16px; }
    .ci-pagination nav { display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; }
    .ci-pagination a,.ci-pagination span { padding:7px 10px; border:1px solid #eee8df; border-radius:7px; font-size:12px; }
    @media(max-width:900px) {
        .ci-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .ci-main-grid { grid-template-columns:1fr; }
    }
    @media(max-width:560px) {
        .ci-header h1 { font-size:22px; }
        .ci-stat { padding:15px; }
        .ci-stat-value { font-size:23px; }
        .ci-panel { padding:15px; }
        .ci-search { flex-direction:column; }
        .ci-search .ci-btn { width:100%; }
        .ci-guest { align-items:flex-start; flex-direction:column; }
        .ci-guest > div:last-child { width:100%; }
        .ci-guest .ci-btn { width:100%; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="ci-page">
    <div class="ci-header">
        <div>
            <h1>💍 Wedding Check-in</h1>
            <div class="ci-subtitle">Guest attendance, QR scanning and check-in management</div>
        </div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="ci-btn ci-btn-light" style="text-decoration:none;">← Dashboard</a>
    </div>

    <?php if(session('success')): ?>
        <div class="ci-message success" style="display:block;"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="ci-message error" style="display:block;"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="ci-stats">
        <div class="ci-stat">
            <div class="ci-stat-label">Confirmed RSVP Records</div>
            <div class="ci-stat-value"><?php echo e(number_format($stats['confirmed'])); ?></div>
            <div class="ci-stat-note">Confirmed guest registrations</div>
        </div>
        <div class="ci-stat">
            <div class="ci-stat-label">Checked-in Records</div>
            <div class="ci-stat-value"><?php echo e(number_format($stats['checked_in'])); ?></div>
            <div class="ci-stat-note">Successfully checked in</div>
        </div>
        <div class="ci-stat">
            <div class="ci-stat-label">Remaining Records</div>
            <div class="ci-stat-value"><?php echo e(number_format($stats['not_checked_in'])); ?></div>
            <div class="ci-stat-note">Waiting for check-in</div>
        </div>
        <div class="ci-stat">
            <div class="ci-stat-label">Checked-in People</div>
            <div class="ci-stat-value"><?php echo e(number_format($stats['checked_in_people'])); ?></div>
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
                    <button type="button" class="ci-btn ci-btn-gold" id="ci-start">Start Camera</button>
                    <button type="button" class="ci-btn ci-btn-light" id="ci-stop" disabled>Stop Camera</button>
                </div>
                <p class="ci-muted" style="margin:12px 0 0;">Camera permission is requested only when you press Start Camera. Use HTTPS when deployed; localhost is supported for local testing.</p>
            </div>
            <div id="ci-scan-message" class="ci-message"></div>
            <div id="ci-scan-result" class="ci-result">
                <h3 id="ci-result-name"></h3>
                <p id="ci-result-code"></p>
                <p id="ci-result-phone"></p>
                <p id="ci-result-count"></p>
                <p id="ci-result-table"></p>
                <p id="ci-result-status"></p>
                <button type="button" class="ci-btn ci-btn-gold" id="ci-confirm-checkin">Confirm Check-in</button>
            </div>
        </section>

        <section class="ci-panel">
            <h2>🔎 Find Guest</h2>
            <p class="ci-muted">Search by guest name, phone number or invitation code.</p>
            <form method="GET" action="<?php echo e(route('admin.check-in.index')); ?>" class="ci-search">
                <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Name / Phone / WED-XXXXXXXX">
                <button class="ci-btn ci-btn-gold" type="submit">Search</button>
            </form>

            <div class="ci-guest-list">
                <?php $__empty_1 = true; $__currentLoopData = $guests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="ci-guest">
                        <div>
                            <div class="ci-guest-name"><?php echo e($guest->full_name); ?></div>
                            <div class="ci-guest-meta">
                                <?php echo e($guest->invitation_code ?: 'No invitation code'); ?>

                                · <?php echo e($guest->phone ?: 'No phone'); ?><br>
                                Guests: <?php echo e($guest->guest_count); ?>

                                · Table: <?php echo e($guest->table_number ?: 'Not assigned'); ?>

                            </div>
                            <div style="margin-top:8px;">
                                <?php if($guest->checked_in_at): ?>
                                    <span class="ci-status ci-status-done">Checked In</span>
                                <?php elseif($guest->rsvp_status === 'confirmed'): ?>
                                    <span class="ci-status ci-status-wait">Confirmed · Not Checked In</span>
                                <?php else: ?>
                                    <span class="ci-status ci-status-no"><?php echo e(ucfirst($guest->rsvp_status)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <?php if($guest->checked_in_at): ?>
                                <span class="ci-muted"><?php echo e($guest->checked_in_at->format('d M, h:i A')); ?></span>
                            <?php elseif($guest->rsvp_status === 'confirmed'): ?>
                                <form method="POST" action="<?php echo e(route('admin.check-in.store', $guest)); ?>" onsubmit="return confirm('Confirm check-in for <?php echo e(addslashes($guest->full_name)); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <button class="ci-btn ci-btn-gold ci-check-btn" type="submit">✓ Check In</button>
                                </form>
                            <?php else: ?>
                                <span class="ci-muted">Not eligible</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="ci-muted">No guests found.</p>
                <?php endif; ?>
            </div>

            <div class="ci-pagination"><?php echo e($guests->links()); ?></div>
        </section>
    </div>

    <section class="ci-panel">
        <h2>🕒 Recent Check-in History</h2>
        <div class="ci-history">
            <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="ci-history-row">
                    <div>
                        <strong><?php echo e($item->full_name); ?></strong>
                        <div class="ci-muted"><?php echo e($item->invitation_code ?: 'No invitation code'); ?> · <?php echo e($item->guest_count); ?> guest(s)</div>
                    </div>
                    <div style="text-align:right;">
                        <span class="ci-status ci-status-done">Checked In</span>
                        <div class="ci-muted" style="margin-top:5px;"><?php echo e($item->checked_in_at->format('d M Y, h:i A')); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="ci-muted">No check-in history yet.</p>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const readerId = 'ci-reader';
    const startButton = document.getElementById('ci-start');
    const stopButton = document.getElementById('ci-stop');
    const resultBox = document.getElementById('ci-scan-result');
    const messageBox = document.getElementById('ci-scan-message');
    const checkinButton = document.getElementById('ci-confirm-checkin');

    let scanner = null;
    let currentGuest = null;
    let processing = false;

    function showMessage(message, type) {
        messageBox.textContent = message;
        messageBox.className = 'ci-message ' + type;
    }

    function setGuest(guest) {
        currentGuest = guest;
        resultBox.style.display = 'block';
        document.getElementById('ci-result-name').textContent = guest.full_name;
        document.getElementById('ci-result-code').textContent = 'Invitation: ' + (guest.invitation_code || 'N/A');
        document.getElementById('ci-result-phone').textContent = 'Phone: ' + (guest.phone || 'N/A');
        document.getElementById('ci-result-count').textContent = 'Guest count: ' + guest.guest_count;
        document.getElementById('ci-result-table').textContent = 'Table: ' + (guest.table_number || 'Not assigned');
        document.getElementById('ci-result-status').textContent =
            'RSVP: ' + guest.rsvp_status + ' · ' +
            (guest.checked_in_at ? 'Already checked in' : 'Not checked in');

        checkinButton.style.display =
            guest.rsvp_status === 'confirmed' && !guest.checked_in_at ? 'inline-block' : 'none';

        if (guest.checked_in_at) {
            showMessage('This guest has already checked in.', 'success');
        } else if (guest.rsvp_status !== 'confirmed') {
            showMessage('Only confirmed guests can check in.', 'error');
        } else {
            showMessage('Guest found. Please verify details before check-in.', 'success');
        }
    }

    async function lookupGuest(payload) {
        if (processing) return;
        processing = true;
        try {
            const response = await fetch(<?php echo json_encode(route('admin.check-in.lookup', [], false)) ?>, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ payload: payload })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Guest not found.');
            setGuest(data.guest);
        } catch (error) {
            showMessage(error.message, 'error');
        } finally {
            processing = false;
        }
    }

    startButton.addEventListener('click', async function () {
        if (typeof Html5Qrcode === 'undefined') {
            showMessage('QR scanner library could not load. Check your internet connection.', 'error');
            return;
        }
        try {
            if (!scanner) scanner = new Html5Qrcode(readerId);
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                async function (decodedText) {
                    await lookupGuest(decodedText);
                    await stopScanner();
                },
                function () {}
            );
            startButton.disabled = true;
            stopButton.disabled = false;
            showMessage('Camera is running. Point it at the invitation QR code.', 'success');
        } catch (error) {
            showMessage('Unable to start camera. Please allow camera access and try again.', 'error');
        }
    });

    async function stopScanner() {
        if (scanner && scanner.isScanning) {
            try { await scanner.stop(); } catch (error) {}
        }
        startButton.disabled = false;
        stopButton.disabled = true;
    }

    stopButton.addEventListener('click', stopScanner);

    checkinButton.addEventListener('click', async function () {
        if (!currentGuest) return;
        checkinButton.disabled = true;
        try {
            const response = await fetch(
                '/admin/check-in/' + encodeURIComponent(currentGuest.id),
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                }
            );
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Check-in failed.');
            setGuest(data.guest);
            showMessage(data.message, data.status === 'checked_in' || data.status === 'already_checked_in' ? 'success' : 'error');
        } catch (error) {
            showMessage(error.message, 'error');
        } finally {
            checkinButton.disabled = false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/Pech/Documents/Pech/wedding-mini-app/resources/views/admin/check-in/index.blade.php ENDPATH**/ ?>