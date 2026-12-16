
@extends('layouts.admin')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-header">
        <div>
            <h1>Dashboard</h1>
            <p>ផ្ទាំងគ្រប់គ្រងកម្មវិធីអាពាហ៍ពិពាហ៍</p>
        </div>
        <div class="dashboard-date">
            {{ now()->format('D, d M Y') }}
        </div>
    </div>

    <section class="welcome-card">
        <div>
            <span class="welcome-label">WEDDING MANAGEMENT SYSTEM</span>
            <h2>Welcome to Wedding Admin 💍</h2>
            <p>Manage your guests, wedding events and photo gallery in one place.</p>
        </div>
        <div class="welcome-decoration">💍</div>
    </section>

    <div class="section-heading">
        <h3>Guest Overview</h3>
        <a href="{{ route('admin.guests.index') }}">View all guests →</a>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span>Total Guests</span>
                <span class="stat-icon gold">♙</span>
            </div>
            <div class="stat-number">{{ number_format($totalGuests) }}</div>
            <div class="stat-description">Total invited people</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Confirmed</span>
                <span class="stat-icon green">✓</span>
            </div>
            <div class="stat-number">{{ number_format($confirmedGuests) }}</div>
            <div class="stat-description">Confirmed attendance</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Pending</span>
                <span class="stat-icon orange">◷</span>
            </div>
            <div class="stat-number">{{ number_format($pendingGuests) }}</div>
            <div class="stat-description">Waiting for response</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Declined</span>
                <span class="stat-icon red">×</span>
            </div>
            <div class="stat-number">{{ number_format($declinedGuests) }}</div>
            <div class="stat-description">Unable to attend</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Checked In</span>
                <span class="stat-icon blue">✓</span>
            </div>
            <div class="stat-number">{{ number_format($checkedInGuests) }}</div>
            <div class="stat-description">Guests checked in</div>
        </div>

    </div>

    <div class="section-heading">
        <h3>Photo Gallery Overview</h3>
        <a href="{{ route('admin.photos.index') }}">Manage photos →</a>
    </div>

    <div class="stats-grid photo-stats">

        <div class="stat-card">
            <div class="stat-top">
                <span>Total Photos</span>
                <span class="stat-icon gold">▧</span>
            </div>
            <div class="stat-number">{{ number_format($totalPhotos) }}</div>
            <div class="stat-description">All uploaded photos</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Pending Photos</span>
                <span class="stat-icon orange">◷</span>
            </div>
            <div class="stat-number">{{ number_format($pendingPhotos) }}</div>
            <div class="stat-description">Waiting for approval</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span>Approved Photos</span>
                <span class="stat-icon green">✓</span>
            </div>
            <div class="stat-number">{{ number_format($approvedPhotos) }}</div>
            <div class="stat-description">Approved for gallery</div>
        </div>

    </div>

    <div class="dashboard-columns">

        <section class="dashboard-panel">
            <div class="panel-header">
                <div>
                    <h3>Recent Guests</h3>
                    <p>Latest registered guests</p>
                </div>
                <a href="{{ route('admin.guests.index') }}">View All →</a>
            </div>

            @forelse($recentGuests as $guest)
                <div class="guest-row">
                    <div class="guest-avatar">
                        {{ mb_substr($guest->full_name, 0, 1) }}
                    </div>

                    <div class="guest-info">
                        <strong>{{ $guest->full_name }}</strong>
                        <span>
                            {{ ucfirst($guest->guest_side) }}
                            · {{ $guest->created_at?->format('d M Y') }}
                        </span>
                    </div>

                    <div class="guest-status">
                        @if($guest->rsvp_status === 'confirmed')
                            <span class="status confirmed">Confirmed</span>
                        @elseif($guest->rsvp_status === 'declined')
                            <span class="status declined">Declined</span>
                        @else
                            <span class="status pending">Pending</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div>♙</div>
                    <p>No guests registered yet.</p>
                    <a href="{{ route('admin.guests.create') }}">Add your first guest</a>
                </div>
            @endforelse
        </section>

        <section class="dashboard-panel">
            <div class="panel-header">
                <div>
                    <h3>Upcoming Events</h3>
                    <p>Published wedding schedule</p>
                </div>
                <a href="{{ route('admin.events.index') }}">View All →</a>
            </div>

            @forelse($upcomingEvents as $event)
                <div class="event-row">
                    <div class="event-date">
                        @if($event->starts_at)
                            <strong>{{ $event->starts_at->format('d') }}</strong>
                            <span>{{ $event->starts_at->format('M') }}</span>
                        @else
                            <strong>--</strong>
                            <span>---</span>
                        @endif
                    </div>

                    <div class="event-info">
                        <strong>{{ $event->title_km }}</strong>
                        @if($event->title_en)
                            <span>{{ $event->title_en }}</span>
                        @endif
                        <small>
                            {{ $event->starts_at?->format('h:i A') }}
                            @if($event->location)
                                · {{ $event->location }}
                            @endif
                        </small>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div>▣</div>
                    <p>No upcoming events.</p>
                    <a href="{{ route('admin.events.create') }}">Create an event</a>
                </div>
            @endforelse
        </section>

    </div>

    <section class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="action-list">
            <a href="{{ route('admin.guests.create') }}" class="action-button">
                <span>＋</span> Add New Guest
            </a>
            <a href="{{ route('admin.events.create') }}" class="action-button">
                <span>▣</span> Create Event
            </a>
            <a href="{{ route('admin.photos.index') }}" class="action-button">
                <span>▧</span> Review Photos
            </a>
            <a href="{{ route('admin.settings.index') }}" class="action-button">
                <span>⚙</span> Wedding Settings
            </a>
        </div>
    </section>

</div>

@endsection

@push('styles')
<style>
.dashboard-page {
    color: #292524;
    max-width: 1500px;
    margin: auto;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.dashboard-header h1 {
    font-size: 25px;
    font-weight: 800;
}

.dashboard-header p {
    color: #78716c;
    font-size: 13px;
    margin-top: 6px;
}

.dashboard-date {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 11px 15px;
    color: #78716c;
    font-size: 12px;
}

.welcome-card {
    position: relative;
    overflow: hidden;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(115deg, #9b651c, #d9a85b);
    color: #fff;
    padding: 30px;
    border-radius: 18px;
    margin-bottom: 30px;
}

.welcome-label {
    font-size: 10px;
    letter-spacing: 1.5px;
    opacity: .85;
    font-weight: 700;
}

.welcome-card h2 {
    font-size: 23px;
    margin: 10px 0;
}

.welcome-card p {
    font-size: 13px;
    opacity: .9;
}

.welcome-decoration {
    font-size: 75px;
    opacity: .25;
    padding-right: 20px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 28px 0 15px;
}

.section-heading h3,
.panel-header h3,
.quick-actions h3 {
    font-size: 16px;
    font-weight: 800;
}

.section-heading a,
.panel-header a {
    color: #a36d20;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 15px;
}

.photo-stats {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.stat-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 15px;
    padding: 19px;
    min-width: 0;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #78716c;
    font-size: 12px;
    gap: 8px;
}

.stat-icon {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    font-size: 17px;
    font-weight: 800;
}

.gold { background: #f8edda; color: #a36d20; }
.green { background: #e5f5eb; color: #27834d; }
.orange { background: #fff1dc; color: #c47a18; }
.red { background: #fee9e7; color: #c24135; }
.blue { background: #e7f0ff; color: #3268b3; }

.stat-number {
    font-size: 27px;
    font-weight: 800;
    margin-top: 15px;
}

.stat-description {
    color: #a8a29e;
    font-size: 11px;
    margin-top: 5px;
}

.dashboard-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-top: 30px;
}

.dashboard-panel,
.quick-actions {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 15px;
    padding: 22px;
    min-width: 0;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.panel-header p {
    color: #a8a29e;
    font-size: 11px;
    margin-top: 5px;
}

.guest-row,
.event-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-top: 1px solid #f5f5f4;
}

.guest-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #f5e2c5;
    color: #8a5a16;
    display: grid;
    place-items: center;
    font-weight: 800;
    flex-shrink: 0;
}

.guest-info,
.event-info {
    flex: 1;
    min-width: 0;
}

.guest-info strong,
.event-info strong {
    display: block;
    font-size: 12px;
}

.guest-info span,
.event-info span,
.event-info small {
    display: block;
    color: #a8a29e;
    font-size: 10px;
    margin-top: 4px;
}

.event-date {
    width: 43px;
    height: 48px;
    background: #f8edda;
    color: #94651e;
    border-radius: 9px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.event-date strong {
    font-size: 17px;
}

.event-date span {
    font-size: 10px;
    margin-top: 0;
}

.status {
    padding: 5px 8px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.status.confirmed { background: #e5f5eb; color: #27834d; }
.status.pending { background: #fff1dc; color: #b7791f; }
.status.declined { background: #fee9e7; color: #c24135; }

.empty-state {
    text-align: center;
    padding: 25px 10px;
    color: #a8a29e;
    font-size: 12px;
}

.empty-state div {
    font-size: 28px;
    margin-bottom: 8px;
}

.empty-state a {
    display: inline-block;
    margin-top: 10px;
    color: #a36d20;
    text-decoration: none;
    font-weight: 700;
}

.quick-actions {
    margin-top: 20px;
}

.action-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 17px;
}

.action-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 15px;
    border: 1px solid #eee;
    border-radius: 10px;
    color: #57534e;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.action-button:hover {
    background: #f8edda;
    border-color: #e8c88e;
    color: #8a5a16;
}

.action-button span {
    color: #a36d20;
    font-size: 16px;
}

@media(max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .dashboard-columns {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-header h1 {
        font-size: 21px;
    }

    .welcome-card {
        padding: 22px;
    }

    .welcome-card h2 {
        font-size: 19px;
    }

    .welcome-decoration {
        font-size: 48px;
        padding: 0;
    }
}

@media(max-width: 420px) {
    .dashboard-date {
        display: none;
    }

    .stat-card {
        padding: 14px;
    }

    .stat-number {
        font-size: 23px;
    }

    .guest-row {
        flex-wrap: wrap;
    }
}
</style>
@endpush
