<?php $__env->startSection('title', 'Guest Details | Wedding Admin'); ?>

<?php $__env->startPush('styles'); ?>
<style>

        * { box-sizing:border-box; }
        body {
            margin:0;
            background:#f8f7f4;
            color:#29251f;
            font-family:'Plus Jakarta Sans','Battambang',sans-serif;
        }
        .container { width:100%; max-width:none; margin:0; padding:0; }
        .heading { display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; gap:15px; }
        h1 { font-size:25px; margin:0; }
        .subtitle { color:#888; font-size:13px; margin-top:7px; }
        .panel { background:white; border:1px solid #eee9e1; border-radius:14px; padding:28px; }
        .grid { display:grid; grid-template-columns:repeat(2,1fr); gap:22px; }
        .item { border-bottom:1px solid #f0eee9; padding-bottom:15px; }
        .label { color:#999; font-size:11px; margin-bottom:7px; }
        .value { font-size:14px; font-weight:700; overflow-wrap:anywhere; }
        .code { background:#faf5eb; padding:22px; border-radius:12px; text-align:center; margin-bottom:25px; }
        .code strong { display:block; font-size:23px; color:#a36a16; letter-spacing:2px; margin-top:8px; }
        .badge { display:inline-block; padding:6px 12px; border-radius:20px; font-size:11px; }
        .confirmed { background:#e8f7ed; color:#21864a; }
        .pending { background:#fff4dc; color:#a66c0c; }
        .declined { background:#ffeded; color:#c0392b; }
        .btn { display:inline-block; padding:11px 17px; border-radius:9px; text-decoration:none; font-size:12px; font-weight:700; font-family:inherit; }
        .gold { background:#b7791f; color:white; }
        .light { background:#f5e2c5; color:#80551b; }
        @media(max-width:650px) {
            .container { padding:18px; }
            .grid { grid-template-columns:1fr; }
            .heading { align-items:flex-start; flex-direction:column; }
        }
    
.main > .container { padding: 0 !important; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="heading">
        <div>
            <h1>Guest Details</h1>
            <div class="subtitle">ព័ត៌មានលម្អិតរបស់ភ្ញៀវ</div>
        </div>
        <a href="<?php echo e(route('admin.guests.index')); ?>" class="btn light">← Back to Guests</a>
    </div>

    <div class="panel">
        <div class="code">
            <div class="label">INVITATION CODE</div>
            <strong><?php echo e($guest->invitation_code ?? 'Not assigned'); ?></strong>
        </div>


        <?php if(session('success')): ?>
            <div style="padding:13px;background:#e8f7ed;color:#21864a;border-radius:9px;margin-bottom:18px;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="padding:13px;background:#ffeded;color:#c0392b;border-radius:9px;margin-bottom:18px;">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php ($personalInvitationUrl = $personalInvitationUrl ?? route('invitation.show', ['code' => $guest->invitation_code])); ?>
        <?php ($invitationMessageKm = $invitationMessageKm ?? "សូមគោរពអញ្ជើញ {$guest->full_name} 💍\n\nយើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញលោកអ្នកចូលរួមជាភ្ញៀវកិត្តិយស ក្នុងពិធីសិរីមង្គលអាពាហ៍ពិពាហ៍របស់យើងខ្ញុំ។\n\n🔗 {$personalInvitationUrl}"); ?>


        <section style="background:#fffdf8;border:1px solid #eadfc9;padding:22px;border-radius:12px;margin-bottom:25px;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                <div>
                    <div class="label">AUTO-GENERATED INVITATION MESSAGE</div>
                    <strong style="font-size:16px;color:#80551b;">សារអញ្ជើញភ្ញៀវ / Ready to Share</strong>
                </div>
                <span style="font-size:11px;color:#21864a;background:#e8f7ed;padding:6px 10px;border-radius:20px;">Generated automatically</span>
            </div>
            <textarea id="invitationMessage" readonly rows="9" style="width:100%;padding:14px;border:1px solid #e7e0d5;border-radius:9px;background:#fff;color:#29251f;font:14px/1.9 'Battambang',sans-serif;resize:vertical;"><?php echo e($invitationMessageKm); ?></textarea>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;">
                <button type="button" class="btn gold" onclick="copyInvitationMessage()">Copy Message</button>
                <a class="btn light" target="_blank" rel="noopener" href="https://t.me/share/url?url=<?php echo e(urlencode($personalInvitationUrl)); ?>&text=<?php echo e(urlencode($invitationMessageKm)); ?>">Share Telegram</a>
                <a class="btn light" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo e(urlencode($invitationMessageKm)); ?>">Share WhatsApp</a>
                <button type="button" class="btn light" onclick="shareInvitationMessage()">More Share Options</button>
            </div>
            <p style="font-size:11px;color:#888;margin:12px 0 0;">សារនេះបង្កើតដោយស្វ័យប្រវត្តិ ប៉ុន្តែមិនផ្ញើទៅភ្ញៀវដោយស្វ័យប្រវត្តិទេ។ អ្នកអាចចម្លង ឬចុច Share ដោយខ្លួនឯង។</p>
        </section>

        <div style="text-align:center;background:#faf8f4;padding:22px;border-radius:12px;margin-bottom:25px;">
            <div class="label">PERSONALIZED INVITATION LINK</div>
            <div style="display:flex;gap:8px;max-width:720px;margin:12px auto;flex-wrap:wrap;">
                <input id="personalInvitationUrl" type="text" readonly value="<?php echo e($personalInvitationUrl); ?>"
                       style="flex:1;min-width:220px;padding:12px;border:1px solid #e7e2d9;border-radius:9px;background:#fff;color:#514438;">
                <button type="button" class="btn gold" onclick="copyPersonalInvitation()">Copy Link</button>
                <a class="btn light" target="_blank" rel="noopener"
                   href="https://t.me/share/url?url=<?php echo e(urlencode($personalInvitationUrl)); ?>&text=<?php echo e(urlencode('Wedding invitation for ' . $guest->full_name)); ?>">Share Telegram</a>
            </div>
            <div class="label" style="margin-top:20px;">GUEST INVITATION QR CODE</div>
            <div id="guestQrCode" style="display:flex;justify-content:center;margin:15px auto;"></div>
            <div style="font-size:12px;color:#888;margin-bottom:15px;">
                Scan this QR code to open <?php echo e($guest->full_name); ?>'s personal wedding invitation
            </div>
            <button type="button" class="btn light" onclick="window.print()">Print Invitation</button>
        </div>

        <div style="padding:18px;background:#faf8f4;border-radius:12px;margin-bottom:25px;">
            <div class="label">CHECK-IN STATUS</div>

            <?php if($guest->checked_in_at): ?>
                <div style="color:#21864a;font-weight:700;margin:10px 0;">
                    ✓ Checked In
                </div>
                <div style="font-size:12px;color:#777;">
                    <?php echo e($guest->checked_in_at->format('d M Y, h:i A')); ?>

                </div>
            <?php elseif($guest->rsvp_status === 'confirmed'): ?>
                <div style="color:#a66c0c;font-weight:700;margin:10px 0;">
                    Not Checked In
                </div>
                <form method="POST" action="<?php echo e(route('admin.guests.check-in', $guest)); ?>"
                      onsubmit="return confirm('Confirm guest check-in?')">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn gold">✓ Check In Guest</button>
                </form>
            <?php else: ?>
                <div style="color:#c0392b;font-size:13px;margin-top:10px;">
                    Guest must have Confirmed RSVP before check-in.
                </div>
            <?php endif; ?>
        </div>

        <div class="grid">
            <div class="item">
                <div class="label">Full Name / ឈ្មោះពេញ</div>
                <div class="value"><?php echo e($guest->full_name); ?></div>
            </div>

            <div class="item">
                <div class="label">Phone Number / លេខទូរស័ព្ទ</div>
                <div class="value"><?php echo e($guest->phone ?: '—'); ?></div>
            </div>

            <div class="item">
                <div class="label">Guest Side / ខាងភ្ញៀវ</div>
                <div class="value"><?php echo e(ucfirst($guest->guest_side)); ?></div>
            </div>

            <div class="item">
                <div class="label">Guest Count / ចំនួនភ្ញៀវ</div>
                <div class="value"><?php echo e($guest->guest_count); ?></div>
            </div>

            <div class="item">
                <div class="label">Table Number / លេខតុ</div>
                <div class="value"><?php echo e($guest->table_number ?: '—'); ?></div>
            </div>

            <div class="item">
                <div class="label">RSVP Status / ស្ថានភាព</div>
                <div>
                    <span class="badge <?php echo e($guest->rsvp_status); ?>">
                        <?php echo e(ucfirst($guest->rsvp_status)); ?>

                    </span>
                </div>
            </div>

            <div class="item">
                <div class="label">Check-in Time</div>
                <div class="value">
                    <?php echo e($guest->checked_in_at?->format('d M Y, h:i A') ?? 'Not checked in'); ?>

                </div>
            </div>

            <div class="item">
                <div class="label">Created At</div>
                <div class="value"><?php echo e($guest->created_at?->format('d M Y, h:i A')); ?></div>
            </div>

            <div class="item" style="grid-column:1/-1">
                <div class="label">Notes / កំណត់ចំណាំ</div>
                <div class="value"><?php echo e($guest->notes ?: '—'); ?></div>
            </div>
        </div>

        <div style="margin-top:25px">
            <a href="<?php echo e(route('admin.guests.edit', $guest)); ?>" class="btn gold">Edit Guest</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const invitationUrl = <?php echo json_encode(route('invitation.show', ['code' => $guest->invitation_code]), 512) ?>;

    function copyInvitationMessage() {
        const message = document.getElementById('invitationMessage').value;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(message).then(() => alert('Invitation message copied!'));
        } else {
            const field = document.getElementById('invitationMessage');
            field.focus();
            field.select();
            document.execCommand('copy');
            alert('Invitation message copied!');
        }
    }

    async function shareInvitationMessage() {
        const message = document.getElementById('invitationMessage').value;
        if (navigator.share) {
            try {
                await navigator.share({ title: 'Wedding Invitation', text: message, url: invitationUrl });
            } catch (error) {
                if (error.name !== 'AbortError') alert('Unable to open sharing options. Please copy the message.');
            }
        } else {
            copyInvitationMessage();
        }
    }

    function copyPersonalInvitation() {
        const input = document.getElementById('personalInvitationUrl');
        input.select();
        input.setSelectionRange(0, 99999);
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(input.value).then(() => alert('Invitation link copied!'));
        } else {
            document.execCommand('copy');
            alert('Invitation link copied!');
        }
    }
    if (typeof QRCode !== 'undefined') {
        new QRCode(document.getElementById('guestQrCode'), {
            text: invitationUrl,
            width: 190,
            height: 190,
            colorDark: '#29251f',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/Pech/Documents/Pech/wedding-mini-app/resources/views/admin/guests/show.blade.php ENDPATH**/ ?>