@extends('layouts.admin')

@section('title', 'Guest Details | Wedding Admin')

@push('styles')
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
@endpush

@section('content')
<div class="container">
    <div class="heading">
        <div>
            <h1>Guest Details</h1>
            <div class="subtitle">ព័ត៌មានលម្អិតរបស់ភ្ញៀវ</div>
        </div>
        <a href="{{ route('admin.guests.index') }}" class="btn light">← Back to Guests</a>
    </div>

    <div class="panel">
        <div class="code">
            <div class="label">INVITATION CODE</div>
            <strong>{{ $guest->invitation_code ?? 'Not assigned' }}</strong>
        </div>


        @if(session('success'))
            <div style="padding:13px;background:#e8f7ed;color:#21864a;border-radius:9px;margin-bottom:18px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="padding:13px;background:#ffeded;color:#c0392b;border-radius:9px;margin-bottom:18px;">
                {{ session('error') }}
            </div>
        @endif

        @php($personalInvitationUrl = route('wedding.home', ['to' => $guest->full_name]))
@php($invitationMessage = "សូមគោរពអញ្ជើញ {$guest->full_name} 💍✨\n\nយើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញលោកអ្នកចូលរួមជាភ្ញៀវកិត្តិយស ក្នុងពិធីសិរីមង្គលអាពាហ៍ពិពាហ៍របស់៖\n\nឡុន ពេជ្រ & ជួប សុខធីតា ❤️\n\n📅 ថ្ងៃអាទិត្យ ទី០៣ ខែមករា ឆ្នាំ២០២៧\n🕟 វេលាម៉ោង ៤:៣០ ល្ងាច\n📍 ភូមិព្រៃទប់ ឃុំបឹងសាលាខាងជើង ស្រុកកំពង់ត្រាច ខេត្តកំពត\n\nសូមចុចលើតំណភ្ជាប់ខាងក្រោមដើម្បីបើកធៀបការផ្ទាល់ខ្លួនរបស់លោកអ្នក៖\n{$personalInvitationUrl}\n\nសូមអរគុណដ៏ជ្រាលជ្រៅទុកជាមុន! 🙏💐")

        <div style="text-align:center;background:#faf8f4;padding:22px;border-radius:12px;margin-bottom:25px;">
            <div class="label">PERSONALIZED INVITATION LINK</div>
            <div style="display:flex;gap:8px;max-width:720px;margin:12px auto;flex-wrap:wrap;">
                <input id="personalInvitationUrl" type="text" readonly value="{{ $personalInvitationUrl }}"
                       style="flex:1;min-width:220px;padding:12px;border:1px solid #e7e2d9;border-radius:9px;background:#fff;color:#514438;">
                <button type="button" class="btn gold" onclick="copyPersonalInvitation()">Copy Link</button>
                <button type="button" class="btn light" onclick="copyInvitationMessage()">Copy Message</button>
                <a class="btn light" target="_blank" rel="noopener"
                   href="https://t.me/share/url?url={{ urlencode($personalInvitationUrl) }}&text={{ urlencode($invitationMessage) }}">Share Telegram</a>
            </div>
            <div class="label" style="margin-top:20px;">GUEST INVITATION QR CODE</div>
            <div id="guestQrCode" style="display:flex;justify-content:center;margin:15px auto;"></div>
            <div style="font-size:12px;color:#888;margin-bottom:15px;">
                Scan this QR code to open {{ $guest->full_name }}'s personal wedding invitation
            </div>
            <button type="button" class="btn light" onclick="window.print()">Print Invitation</button>
        </div>

        <div style="padding:18px;background:#faf8f4;border-radius:12px;margin-bottom:25px;">
            <div class="label">CHECK-IN STATUS</div>

            @if($guest->checked_in_at)
                <div style="color:#21864a;font-weight:700;margin:10px 0;">
                    ✓ Checked In
                </div>
                <div style="font-size:12px;color:#777;">
                    {{ $guest->checked_in_at->format('d M Y, h:i A') }}
                </div>
            @elseif($guest->rsvp_status === 'confirmed')
                <div style="color:#a66c0c;font-weight:700;margin:10px 0;">
                    Not Checked In
                </div>
                <form method="POST" action="{{ route('admin.guests.check-in', $guest) }}"
                      onsubmit="return confirm('Confirm guest check-in?')">
                    @csrf
                    <button type="submit" class="btn gold">✓ Check In Guest</button>
                </form>
            @else
                <div style="color:#c0392b;font-size:13px;margin-top:10px;">
                    Guest must have Confirmed RSVP before check-in.
                </div>
            @endif
        </div>

        <div class="grid">
            <div class="item">
                <div class="label">Full Name / ឈ្មោះពេញ</div>
                <div class="value">{{ $guest->full_name }}</div>
            </div>

            <div class="item">
                <div class="label">Phone Number / លេខទូរស័ព្ទ</div>
                <div class="value">{{ $guest->phone ?: '—' }}</div>
            </div>

            <div class="item">
                <div class="label">Guest Side / ខាងភ្ញៀវ</div>
                <div class="value">{{ ucfirst($guest->guest_side) }}</div>
            </div>

            <div class="item">
                <div class="label">Guest Count / ចំនួនភ្ញៀវ</div>
                <div class="value">{{ $guest->guest_count }}</div>
            </div>

            <div class="item">
                <div class="label">Table Number / លេខតុ</div>
                <div class="value">{{ $guest->table_number ?: '—' }}</div>
            </div>

            <div class="item">
                <div class="label">RSVP Status / ស្ថានភាព</div>
                <div>
                    <span class="badge {{ $guest->rsvp_status }}">
                        {{ ucfirst($guest->rsvp_status) }}
                    </span>
                </div>
            </div>

            <div class="item">
                <div class="label">Check-in Time</div>
                <div class="value">
                    {{ $guest->checked_in_at?->format('d M Y, h:i A') ?? 'Not checked in' }}
                </div>
            </div>

            <div class="item">
                <div class="label">Created At</div>
                <div class="value">{{ $guest->created_at?->format('d M Y, h:i A') }}</div>
            </div>

            <div class="item" style="grid-column:1/-1">
                <div class="label">Notes / កំណត់ចំណាំ</div>
                <div class="value">{{ $guest->notes ?: '—' }}</div>
            </div>
        </div>

        <div style="margin-top:25px">
            <a href="{{ route('admin.guests.edit', $guest) }}" class="btn gold">Edit Guest</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const invitationUrl = @json($personalInvitationUrl);
    const invitationMessage = @json($invitationMessage);

    async function copyText(text, successMessage) {
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const temporaryInput = document.createElement('textarea');
                temporaryInput.value = text;
                temporaryInput.style.position = 'fixed';
                temporaryInput.style.opacity = '0';
                document.body.appendChild(temporaryInput);
                temporaryInput.select();
                document.execCommand('copy');
                temporaryInput.remove();
            }
            alert(successMessage);
        } catch (error) {
            alert('Copy failed. Please copy manually.');
        }
    }

    function copyInvitationMessage() {
        copyText(invitationMessage, 'Invitation message copied!');
    }

    function copyPersonalInvitation() {
        const input = document.getElementById('personalInvitationUrl');
        input.select();
        input.setSelectionRange(0, 99999);
        copyText(input.value, 'Invitation link copied!');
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
@endpush
