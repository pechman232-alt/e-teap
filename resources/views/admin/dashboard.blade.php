@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>

    :root {
        --wd-primary: #159447;
        --wd-primary-dark: #08783a;
        --wd-primary-soft: #eaf7ef;
        --wd-gold: #c99a45;
        --wd-text: #17211b;
        --wd-muted: #78847c;
        --wd-border: #e8eee9;
        --wd-surface: #ffffff;
        --wd-canvas: #f6f8f6;
        --wd-danger: #dc5252;
        --wd-radius: 18px;
        --wd-shadow: 0 8px 28px rgba(25, 55, 36, .055);
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }
    .dashboard-header h1 {
        color: var(--wd-text);
        font-size: clamp(22px, 2vw, 28px);
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0;
    }
    .dashboard-subtitle {
        color: var(--wd-muted);
        font-size: 13px;
        line-height: 1.6;
        margin: 6px 0 0;
    }
    .welcome-banner {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background: linear-gradient(112deg, #08783a 0%, #159447 58%, #25a85c 100%);
        color: #fff;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 20px;
        padding: clamp(22px, 3vw, 32px);
        margin-bottom: 22px;
        box-shadow: 0 12px 30px rgba(21,148,71,.15);
    }
    .welcome-banner::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 230px;
        height: 230px;
        right: -55px;
        top: -115px;
        border: 1px solid rgba(255,255,255,.19);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.045), 0 0 0 50px rgba(255,255,255,.035);
    }
    .welcome-banner h2 {
        font-size: clamp(19px, 2vw, 24px);
        font-weight: 750;
        letter-spacing: -.4px;
        margin: 0 0 8px;
    }
    .welcome-banner p {
        max-width: 650px;
        color: rgba(255,255,255,.88);
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }
    .dashboard-stat {
        position: relative;
        min-width: 0;
        background: var(--wd-surface);
        border: 1px solid var(--wd-border);
        border-radius: var(--wd-radius);
        padding: 20px;
        box-shadow: var(--wd-shadow);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }
    .dashboard-stat:hover {
        transform: translateY(-3px);
        border-color: #cce8d5;
        box-shadow: 0 12px 30px rgba(25,55,36,.09);
    }
    .dashboard-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin-bottom: 17px;
        border-radius: 13px;
        background: var(--wd-primary-soft);
        color: var(--wd-primary-dark);
        font-size: 21px;
        font-weight: 700;
    }
    .dashboard-stat-label {
        color: var(--wd-muted);
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }
    .dashboard-stat-value {
        color: var(--wd-text);
        font-size: clamp(23px, 2vw, 29px);
        font-weight: 800;
        letter-spacing: -.8px;
        line-height: 1.2;
        margin-top: 9px;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 20px;
    }
    .dashboard-panel {
        min-width: 0;
        background: var(--wd-surface);
        border: 1px solid var(--wd-border);
        border-radius: var(--wd-radius);
        padding: 22px;
        box-shadow: var(--wd-shadow);
    }
    .dashboard-panel h3 {
        color: var(--wd-text);
        font-size: 15px;
        font-weight: 750;
        letter-spacing: -.2px;
        margin: 0 0 8px;
    }
    .dashboard-panel > p {
        line-height: 1.6;
    }
    .dashboard-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #edf1ed;
        border-radius: 12px;
    }
    .dashboard-table {
        width: 100%;
        min-width: 340px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12.5px;
    }
    .dashboard-table th,
    .dashboard-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #edf1ed;
        text-align: left;
        white-space: nowrap;
    }
    .dashboard-table tr:last-child td { border-bottom: 0; }
    .dashboard-table th {
        color: #718078;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .55px;
        text-transform: uppercase;
        background: #f7faf7;
    }
    .dashboard-table td { color: #46534a; }
    .dashboard-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border: 1px solid #d8efdf;
        border-radius: 20px;
        background: var(--wd-primary-soft);
        color: var(--wd-primary-dark);
        font-size: 11px;
        font-weight: 700;
    }
    .dashboard-empty {
        color: #89958d;
        text-align: center;
        padding: 28px 12px;
        font-size: 13px;
        background: #fafcfb;
        border: 1px dashed #dfe8e1;
        border-radius: 12px;
    }
    .dashboard-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--wd-primary-dark);
        text-decoration: none;
        font-size: 12px;
        font-weight: 750;
        margin-top: 12px;
    }
    .dashboard-link:hover { color: #075e2e; text-decoration: underline; }

    @media (max-width: 1100px) {
        .dashboard-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 760px) {
        .dashboard-grid { grid-template-columns: 1fr; gap: 14px; }
        .dashboard-panel { padding: 18px; }
    }
    @media (max-width: 520px) {
        .dashboard-header { align-items: flex-start; margin-bottom: 17px; }
        .dashboard-header h1 { font-size: 22px; }
        .welcome-banner { border-radius: 16px; padding: 21px; }
        .dashboard-stats { gap: 10px; }
        .dashboard-stat { padding: 15px; border-radius: 15px; }
        .dashboard-stat-icon { width: 36px; height: 36px; margin-bottom: 13px; font-size: 18px; }
        .dashboard-stat-value { font-size: 22px; }
    }
    @media (max-width: 360px) {
        .dashboard-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p class="dashboard-subtitle">
            ផ្ទាំងគ្រប់គ្រងកម្មវិធីអាពាហ៍ពិពាហ៍
        </p>
    </div>
</div>

<section class="welcome-banner">
    <h2>Welcome to Wedding Admin 💍</h2>
    <p>Manage your wedding guests, events and photo gallery in one place.</p>
</section>

<section class="dashboard-stats">

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">♙</div>
        <div class="dashboard-stat-label">Total RSVP Records</div>
        <div class="dashboard-stat-value">{{ number_format($totalGuestRecords) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">♧</div>
        <div class="dashboard-stat-label">Total People</div>
        <div class="dashboard-stat-value">{{ number_format($totalGuests) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✓</div>
        <div class="dashboard-stat-label">Confirmed People</div>
        <div class="dashboard-stat-value">{{ number_format($confirmedGuests) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">◷</div>
        <div class="dashboard-stat-label">Pending RSVP Records</div>
        <div class="dashboard-stat-value">{{ number_format($pendingGuestRecords) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✕</div>
        <div class="dashboard-stat-label">Declined RSVP Records</div>
        <div class="dashboard-stat-value">{{ number_format($declinedGuestRecords) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✓</div>
        <div class="dashboard-stat-label">Checked-in People</div>
        <div class="dashboard-stat-value">{{ number_format($checkedInGuests) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">▧</div>
        <div class="dashboard-stat-label">Total Photos</div>
        <div class="dashboard-stat-value">{{ number_format($totalPhotos) }}</div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">◷</div>
        <div class="dashboard-stat-label">Pending Photos</div>
        <div class="dashboard-stat-value">{{ number_format($pendingPhotos) }}</div>
    </div>

</section>


<!-- WEDDING ANALYTICS -->
<section class="dashboard-grid">

    {{-- RSVP Trend --}}
    <div class="dashboard-panel">
        <h3>RSVP Trend</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            RSVP submissions during the last 7 days
        </p>

        @php
            $maxRsvpCount = max(1, (int) $rsvpTrend->max('count'));
        @endphp

        <div style="display:flex; flex-direction:column; gap:15px;">
            @foreach ($rsvpTrend as $point)
                @php
                    $barWidth = $point['count'] > 0
                        ? max(3, ($point['count'] / $maxRsvpCount) * 100)
                        : 0;
                @endphp

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:6px; font-size:13px;">
                        <span style="color:#46534a;">{{ $point['label'] }}</span>
                        <strong style="color:#08783a;">{{ number_format($point['count']) }}</strong>
                    </div>

                    <div style="height:9px; background:#edf5ef; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:{{ $barWidth }}%; background:linear-gradient(90deg,#25a85c,#159447); border-radius:20px;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <p style="font-size:12px; color:#89958d; margin-top:18px;">
            Count represents RSVP records, not individual guests.
        </p>
    </div>

    {{-- Guest Distribution --}}
    <div class="dashboard-panel">
        <h3>Guest Distribution</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            Confirmed people by wedding side
        </p>

        @if (($groomConfirmedPeople + $brideConfirmedPeople) > 0)

            <div style="display:flex; height:14px; width:100%; overflow:hidden; border-radius:20px; background:#edf5ef; margin-bottom:22px;">
                <div style="width:{{ $groomDistributionRate }}%; background:#159447;"></div>
                <div style="width:{{ $brideDistributionRate }}%; background:#25a85c;"></div>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:11px; height:11px; border-radius:50%; background:#159447;"></span>
                            <strong style="color:#46534a;">Groom's Side</strong>
                        </div>
                        <strong style="color:#08783a;">
                            {{ number_format($groomConfirmedPeople) }}
                            <span style="font-size:12px; font-weight:400;">({{ $groomDistributionRate }}%)</span>
                        </strong>
                    </div>
                    <div style="height:9px; background:#edf5ef; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:{{ $groomDistributionRate }}%; background:#159447; border-radius:20px;"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:11px; height:11px; border-radius:50%; background:#25a85c;"></span>
                            <strong style="color:#46534a;">Bride's Side</strong>
                        </div>
                        <strong style="color:#08783a;">
                            {{ number_format($brideConfirmedPeople) }}
                            <span style="font-size:12px; font-weight:400;">({{ $brideDistributionRate }}%)</span>
                        </strong>
                    </div>
                    <div style="height:9px; background:#edf5ef; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:{{ $brideDistributionRate }}%; background:#25a85c; border-radius:20px;"></div>
                    </div>
                </div>

            </div>

        @else
            <div class="dashboard-empty">
                No confirmed guests yet.
            </div>
        @endif

        <p style="font-size:12px; color:#89958d; margin-top:22px;">
            Based on confirmed guest count.
        </p>
    </div>

</section>

<!-- WEDDING EVENT ANALYTICS -->
<section class="dashboard-grid">

    {{-- RSVP Confirmation Rate --}}
    <div class="dashboard-panel">
        <h3>RSVP Confirmation Rate</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            Percentage of RSVP records that are confirmed
        </p>

        <div style="font-size:34px; font-weight:700; color:#159447;">
            {{ number_format($rsvpConfirmationRate, 1) }}%
        </div>

        <div style="height:11px; background:#edf5ef; border-radius:20px; overflow:hidden; margin-top:14px;">
            <div style="height:100%; width:{{ min(100, $rsvpConfirmationRate) }}%; background:linear-gradient(90deg,#25a85c,#159447); border-radius:20px;"></div>
        </div>

        <p style="font-size:12px; color:#89958d; margin-top:14px;">
            Confirmed RSVP records compared with all RSVP records.
        </p>
    </div>

    {{-- Guest Attendance Rate --}}
    <div class="dashboard-panel">
        <h3>Guest Attendance Rate</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            Confirmed guests who have checked in
        </p>

        <div style="font-size:34px; font-weight:700; color:#159447;">
            {{ number_format($attendanceRate, 1) }}%
        </div>

        <div style="height:11px; background:#edf5ef; border-radius:20px; overflow:hidden; margin-top:14px;">
            <div style="height:100%; width:{{ min(100, $attendanceRate) }}%; background:linear-gradient(90deg,#25a85c,#159447); border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:14px; font-size:13px;">
            <span style="color:#46534a;">Checked In</span>
            <strong>{{ number_format($checkedInGuests) }}</strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:7px; font-size:13px;">
            <span style="color:#46534a;">Confirmed Guests</span>
            <strong>{{ number_format($confirmedGuests) }}</strong>
        </div>
    </div>

    {{-- Photo Upload Activity --}}
    <div class="dashboard-panel">
        <h3>Photo Upload Activity</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            Photos uploaded during the last 7 days
        </p>

        @php
            $maxPhotoCount = max(1, (int) $photoUploadTrend->max('count'));
        @endphp

        <div style="display:flex; flex-direction:column; gap:15px;">
            @foreach ($photoUploadTrend as $point)
                @php
                    $photoBarWidth = $point['count'] > 0
                        ? max(3, ($point['count'] / $maxPhotoCount) * 100)
                        : 0;
                @endphp

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:6px; font-size:13px;">
                        <span style="color:#46534a;">{{ $point['label'] }}</span>
                        <strong style="color:#08783a;">{{ number_format($point['count']) }}</strong>
                    </div>

                    <div style="height:9px; background:#edf5ef; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:{{ $photoBarWidth }}%; background:linear-gradient(90deg,#25a85c,#159447); border-radius:20px;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Expected vs Checked-in Guests --}}
    <div class="dashboard-panel">
        <h3>Expected vs Checked-in Guests</h3>
        <p style="color:#78847c; font-size:13px; margin:5px 0 20px;">
            Confirmed guests compared with guests checked in
        </p>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:9px;">
            <span style="color:#46534a; font-size:13px;">Expected Guests</span>
            <strong style="color:#08783a;">{{ number_format($expectedGuests) }}</strong>
        </div>

        <div style="height:13px; background:#edf5ef; border-radius:20px; overflow:hidden; margin-bottom:22px;">
            <div style="height:100%; width:100%; background:#dcefe2; border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:9px;">
            <span style="color:#46534a; font-size:13px;">Checked-in Guests</span>
            <strong style="color:#08783a;">{{ number_format($checkedInGuests) }}</strong>
        </div>

        <div style="height:13px; background:#edf5ef; border-radius:20px; overflow:hidden;">
            <div style="height:100%; width:{{ min(100, $expectedGuests > 0 ? ($checkedInGuests / $expectedGuests) * 100 : 0) }}%; background:linear-gradient(90deg,#25a85c,#159447); border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:18px; padding-top:13px; border-top:1px solid #f0ebe4; font-size:13px;">
            <span style="color:#46534a;">Remaining Guests</span>
            <strong style="color:#159447;">{{ number_format($remainingGuests) }}</strong>
        </div>
    </div>

</section>

<section class="dashboard-grid">

    <div class="dashboard-panel">
        <h3>Guest Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Guests</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Confirmed</td>
                        <td>{{ number_format($confirmedGuests) }}</td>
                    </tr>
                    <tr>
                        <td>Pending</td>
                        <td>{{ number_format($pendingGuests) }}</td>
                    </tr>
                    <tr>
                        <td>Declined</td>
                        <td>{{ number_format($declinedGuests) }}</td>
                    </tr>
                    <tr>
                        <td>Checked In</td>
                        <td>{{ number_format($checkedInGuests) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="{{ route('admin.guests.index') }}">
                View All Guests →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Guest Side Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Guest Side</th>
                        <th>RSVP Records</th>
                        <th>Confirmed People</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Groom's Side</td>
                        <td>{{ number_format($groomGuestRecords) }}</td>
                        <td>{{ number_format($groomConfirmedPeople) }}</td>
                    </tr>
                    <tr>
                        <td>Bride's Side</td>
                        <td>{{ number_format($brideGuestRecords) }}</td>
                        <td>{{ number_format($brideConfirmedPeople) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="{{ route('admin.guests.index') }}">
                Manage Guest List →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Check-in Progress</h3>

        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin:18px 0 10px;">
            <strong style="font-size:28px; color:#159447;">
                {{ number_format($checkInRate, 1) }}%
            </strong>
            <span style="color:#777; font-size:13px;">Attendance Progress</span>
        </div>

        <div
            role="progressbar"
            aria-label="Guest check-in progress"
            aria-valuenow="{{ $checkInRate }}"
            aria-valuemin="0"
            aria-valuemax="100"
            style="width:100%; height:12px; background:#e8f2eb; border-radius:20px; overflow:hidden;"
        >
            <div style="height:100%; width:{{ min(100, max(0, $checkInRate)) }}%; background:#159447; border-radius:20px; transition:width .3s ease;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:16px;">
            <div>
                <div style="font-size:12px; color:#777;">Checked In</div>
                <strong>{{ number_format($checkedInGuests) }}</strong>
            </div>

            <div style="text-align:right;">
                <div style="font-size:12px; color:#777;">Not Yet Arrived</div>
                <strong>{{ number_format(max(0, $confirmedGuests - $checkedInGuests)) }}</strong>
            </div>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="{{ route('admin.guests.index') }}">
                Manage Check-in →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Photo Gallery Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <tbody>
                    <tr>
                        <td>Total Photos</td>
                        <td>{{ number_format($totalPhotos) }}</td>
                    </tr>
                    <tr>
                        <td>Pending Approval</td>
                        <td>{{ number_format($pendingPhotos) }}</td>
                    </tr>
                    <tr>
                        <td>Approved</td>
                        <td>{{ number_format($approvedPhotos) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="{{ route('admin.photos.index') }}">
                Manage Photos →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Recent Guests</h3>

        @if($recentGuests->isNotEmpty())
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentGuests as $guest)
                            <tr>
                                <td>{{ $guest->full_name }}</td>
                                <td>{{ $guest->guest_count }}</td>
                                <td>
                                    <span class="dashboard-badge">
                                        {{ ucfirst($guest->rsvp_status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="dashboard-empty">
                No guests registered yet.
            </div>
        @endif

        <a class="dashboard-link" href="{{ route('admin.guests.index') }}">
            View Guest Management →
        </a>
    </div>

    <div class="dashboard-panel">
        <h3>Upcoming Wedding Events</h3>

        @if($upcomingEvents->isNotEmpty())
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingEvents as $event)
                            <tr>
                                <td>
                                    {{ $event->title_en ?: $event->title_km }}
                                </td>
                                <td>
                                    {{ $event->starts_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="dashboard-empty">
                No upcoming published events.
            </div>
        @endif

        <a class="dashboard-link" href="{{ route('admin.events.index') }}">
            Manage Wedding Events →
        </a>
    </div>

</section>

@endsection
