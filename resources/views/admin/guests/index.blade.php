@extends('layouts.admin')

@section('title', 'Guest Management | Wedding Admin')

@push('styles')
<style>

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f8f7f4;
            color: #29251f;
            font-family: 'Plus Jakarta Sans', 'Battambang', sans-serif;
        }
        .container { width: 100%; max-width: none; margin: 0; padding: 0; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:30px; }
        h1 { margin:0; font-size:26px; }
        .subtitle { color:#888; font-size:13px; margin-top:7px; }
        .btn {
            display:inline-block; padding:11px 17px; border:0; border-radius:9px;
            text-decoration:none; cursor:pointer; font-weight:700; font-size:13px;
            font-family:inherit;
        }
        .btn-gold { background:#b7791f; color:white; }
        .btn-light { background:#f5e2c5; color:#80551b; }
        .btn-danger { background:#fff0ee; color:#c0392b; }
        .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:17px; margin-bottom:25px; }
        .stat {
            background:white; border:1px solid #eee9e1; border-radius:13px;
            padding:20px; box-shadow:0 3px 15px #00000005;
        }
        .stat-label { color:#888; font-size:12px; }
        .stat-number { font-size:27px; font-weight:800; margin-top:9px; }
        .panel { background:white; border:1px solid #eee9e1; border-radius:13px; padding:22px; }
        .filters { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
        input, select {
            padding:11px 13px; border:1px solid #e7e2d9; border-radius:8px;
            font-family:inherit; font-size:13px; background:white; min-width:150px;
        }
        input[type=search] { flex:1; min-width:220px; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:850px; }
        th { text-align:left; background:#faf8f4; color:#777; font-size:11px; padding:14px 12px; }
        td { padding:15px 12px; border-bottom:1px solid #f0eee9; font-size:12px; }
        .name { font-weight:700; font-size:13px; }
        .muted { color:#999; margin-top:4px; font-size:11px; }
        .badge { padding:5px 9px; border-radius:20px; font-size:10px; font-weight:700; }
        .confirmed { background:#e8f7ed; color:#21864a; }
        .pending { background:#fff4dc; color:#a66c0c; }
        .declined { background:#ffeded; color:#c0392b; }
        .actions { display:flex; gap:6px; }
        .actions form { margin:0; }
        .alert { padding:13px 16px; border-radius:9px; margin-bottom:18px; background:#e8f7ed; color:#21864a; font-size:13px; }
        .error { background:#ffeded; color:#c0392b; }
        /* Laravel pagination: keep SVG arrows and controls compact */
        .pagination { margin-top:20px; width:100%; overflow-x:auto; }
        .pagination nav { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .pagination nav > div { display:flex; align-items:center; gap:4px; }
        .pagination nav svg { width:16px !important; height:16px !important; max-width:16px; max-height:16px; display:inline-block; }
        .pagination nav a,
        .pagination nav span { display:inline-flex; align-items:center; justify-content:center; min-width:32px; min-height:32px; padding:6px 10px; border-radius:7px; color:#80551b; text-decoration:none; font-size:12px; line-height:1.2; }
        .pagination nav a:hover { background:#f5e2c5; }
        .pagination nav [aria-current="page"] span { background:#b7791f; color:#fff; }
        .pagination nav [aria-disabled="true"] span { color:#b9b1a5; }
        .pagination nav p { margin:0; color:#888; font-size:12px; }
        .pagination nav button { min-width:32px; min-height:32px; padding:6px 10px; border:0; border-radius:7px; background:#faf8f4; color:#80551b; font:inherit; }
        @media(max-width:650px) {
            .pagination nav { justify-content:center; }
            .pagination nav > div { flex-wrap:wrap; justify-content:center; }
        }
        @media(max-width:800px) {
            .container { padding:18px; }
            .stats { grid-template-columns:repeat(2,1fr); gap:10px; }
            .topbar { align-items:flex-start; flex-direction:column; }
            h1 { font-size:22px; }
        }
    
.main > .container { padding: 0 !important; }
</style>
@endpush

@section('content')
<div class="container">

    <div class="topbar">
        <div>
            <h1>Guest Management</h1>
            <div class="subtitle">គ្រប់គ្រងបញ្ជីភ្ញៀវអាពាហ៍ពិពាហ៍</div>
        </div>
        <a href="{{ route('admin.guests.create') }}" class="btn btn-gold">+ Add New Guest</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="stats">
        <div class="stat">
            <div class="stat-label">Total Guest Records</div>
            <div class="stat-number">{{ number_format($totalGuests) }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Confirmed Attendees</div>
            <div class="stat-number">{{ number_format($confirmedGuests) }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Pending RSVP</div>
            <div class="stat-number">{{ number_format($pendingGuests) }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">Declined RSVP</div>
            <div class="stat-number">{{ number_format($declinedGuests) }}</div>
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.guests.index') }}" class="filters">
            <input type="search" name="search" placeholder="Search name, phone or invitation code..."
                   value="{{ request('search') }}">

            <select name="guest_side">
                <option value="">All Guest Sides</option>
                <option value="groom" @selected(request('guest_side') === 'groom')>Groom</option>
                <option value="bride" @selected(request('guest_side') === 'bride')>Bride</option>
            </select>

            <select name="rsvp_status">
                <option value="">All RSVP Status</option>
                <option value="confirmed" @selected(request('rsvp_status') === 'confirmed')>Confirmed</option>
                <option value="pending" @selected(request('rsvp_status') === 'pending')>Pending</option>
                <option value="declined" @selected(request('rsvp_status') === 'declined')>Declined</option>
            </select>

            <button class="btn btn-gold" type="submit">Search / Filter</button>
            <a href="{{ route('admin.guests.index') }}" class="btn btn-light">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>GUEST NAME</th>
                    <th>PHONE</th>
                    <th>SIDE</th>
                    <th>GUEST COUNT</th>
                    <th>TABLE</th>
                    <th>RSVP STATUS</th>
                    <th>INVITATION CODE</th>
                    <th>PERSONAL LINK</th>
                    <th>ACTIONS</th>
                </tr>
                </thead>
                <tbody>
                @forelse($guests as $guest)
                    <tr>
                        <td>{{ $guests->firstItem() + $loop->index }}</td>
                        <td><div class="name">{{ $guest->full_name }}</div></td>
                        <td>{{ $guest->phone ?: '—' }}</td>
                        <td>{{ ucfirst($guest->guest_side) }}</td>
                        <td>{{ $guest->guest_count }}</td>
                        <td>{{ $guest->table_number ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $guest->rsvp_status }}">
                                {{ ucfirst($guest->rsvp_status) }}
                            </span>
                        </td>
                        <td>{{ $guest->invitation_code ?: '—' }}</td>
                        <td>
                            @if($guest->invitation_code)
                                @php($personalLink = route('wedding.home', ['to' => $guest->full_name]))
                                <div class="actions">
                                    <button type="button" class="btn btn-light"
                                            data-invitation-link="{{ $personalLink }}"
                                            onclick="copyGuestInvitation(this)">Copy Link</button>
                                    <a class="btn btn-light"
                                       href="https://t.me/share/url?url={{ urlencode($personalLink) }}&text={{ urlencode('សូមគោរពអញ្ជើញ ' . $guest->full_name . ' 💍✨') }}"
                                       target="_blank" rel="noopener">Telegram</a>
                                </div>
                            @else
                                <span class="muted">No code assigned</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light" href="{{ route('admin.guests.show', $guest) }}">View</a>
                                <a class="btn btn-light" href="{{ route('admin.guests.edit', $guest) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.guests.destroy', $guest) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this guest?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center;padding:45px;color:#999;">
                            No guests found. Click "Add New Guest" to get started.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $guests->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyGuestInvitation(button) {
    const link = button.dataset.invitationLink;
    const original = button.textContent;

    const copied = () => {
        button.textContent = 'Copied!';
        setTimeout(() => button.textContent = original, 1600);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(link).then(copied).catch(() => fallbackCopy(link, copied));
    } else {
        fallbackCopy(link, copied);
    }
}

function fallbackCopy(text, done) {
    const field = document.createElement('textarea');
    field.value = text;
    field.style.position = 'fixed';
    field.style.opacity = '0';
    document.body.appendChild(field);
    field.select();
    try {
        document.execCommand('copy');
        done();
    } finally {
        field.remove();
    }
}
</script>
@endpush
