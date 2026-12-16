@extends('layouts.admin')

@section('title', 'Wedding Events')

@push('styles')
<style>
    .event-page {
        --event-gold: #b7791f;
        --event-gold-dark: #8a5a16;
        --event-ivory: #faf9f6;
        --event-text: #292524;
        --event-muted: #78716c;
        --event-border: #eeeae3;
        color: var(--event-text);
    }

    .event-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .event-page-header h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0;
        letter-spacing: -.5px;
    }

    .event-page-subtitle {
        color: var(--event-muted);
        font-size: 13px;
        margin: 7px 0 0;
    }

    .event-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: var(--event-gold);
        color: #fff !important;
        padding: 12px 19px;
        border-radius: 10px;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid var(--event-gold);
        transition: .2s ease;
        white-space: nowrap;
    }

    .event-btn-primary:hover {
        background: var(--event-gold-dark);
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(183,121,31,.18);
    }

    .event-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .event-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 17px;
        background: #fff;
        border: 1px solid var(--event-border);
        border-radius: 15px;
        padding: 21px;
        min-width: 0;
        transition: .2s ease;
    }

    .event-stat:hover {
        border-color: #dfc69f;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(80,60,30,.05);
    }

    .event-stat-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: #f8eddc;
        color: var(--event-gold-dark);
        font-size: 21px;
    }

    .event-stat:nth-child(2) .event-stat-icon {
        background: #e8f7ed;
        color: #16834a;
    }

    .event-stat:nth-child(3) .event-stat-icon {
        background: #fff4dd;
        color: #b7791f;
    }

    .event-stat-label {
        color: var(--event-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .event-stat-value {
        font-size: 27px;
        line-height: 1.2;
        font-weight: 800;
        margin-top: 5px;
        font-variant-numeric: tabular-nums;
    }

    .event-card {
        background: #fff;
        border: 1px solid var(--event-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(40,30,15,.025);
    }

    .event-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid var(--event-border);
    }

    .event-card-title {
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .event-card-caption {
        color: var(--event-muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .event-filter {
        display: grid;
        grid-template-columns: minmax(180px, 1.5fr) minmax(130px, .8fr) minmax(145px, .9fr) auto auto;
        gap: 10px;
        padding: 17px 22px;
        background: #fffdf9;
        border-bottom: 1px solid var(--event-border);
    }

    .event-input,
    .event-select {
        width: 100%;
        min-width: 0;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #e8e1d6;
        border-radius: 9px;
        background: #fff;
        color: var(--event-text);
        font-size: 12px;
        outline: none;
    }

    .event-input:focus,
    .event-select:focus {
        border-color: var(--event-gold);
        box-shadow: 0 0 0 3px rgba(183,121,31,.09);
    }

    .event-filter-btn,
    .event-reset-btn {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .event-filter-btn {
        background: var(--event-gold);
        color: white;
        border: 1px solid var(--event-gold);
    }

    .event-filter-btn:hover {
        background: var(--event-gold-dark);
    }

    .event-reset-btn {
        background: white;
        color: #78716c;
        border: 1px solid #e8e1d6;
    }

    .event-reset-btn:hover {
        background: #f5f1e9;
    }

    .event-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .event-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .event-table th {
        padding: 14px 16px;
        background: #faf9f6;
        color: #78716c;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid var(--event-border);
    }

    .event-table td {
        padding: 16px;
        font-size: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f0ec;
    }

    .event-table tbody tr {
        transition: background .15s ease;
    }

    .event-table tbody tr:hover {
        background: #fffdf9;
    }

    .event-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .event-number {
        color: #a8a29e;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .event-title-km {
        color: #292524;
        font-weight: 700;
        line-height: 1.6;
        min-width: 145px;
    }

    .event-title-en {
        color: #8b8177;
        font-size: 11px;
        margin-top: 4px;
        line-height: 1.5;
    }

    .event-date {
        font-weight: 700;
        white-space: nowrap;
        color: #44403c;
        line-height: 1.6;
    }

    .event-time {
        font-size: 11px;
        color: var(--event-muted);
        white-space: nowrap;
    }

    .event-location {
        color: #78716c;
        line-height: 1.6;
        min-width: 180px;
        max-width: 300px;
    }

    .event-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .event-status-published {
        background: #e5f7eb;
        color: #187443;
    }

    .event-status-draft {
        background: #fff3d9;
        color: #95600f;
    }

    .event-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .event-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        white-space: nowrap;
    }

    .event-action {
        border: 0;
        background: transparent;
        padding: 4px 0;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .event-action-view,
    .event-action-edit {
        color: #966117;
    }

    .event-action-delete {
        color: #dc4545;
    }

    .event-action:hover {
        text-decoration: underline;
    }

    .event-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: var(--event-muted);
    }

    .event-empty-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .event-empty strong {
        color: var(--event-text);
        font-size: 14px;
    }

    .event-empty p {
        margin: 7px 0 0;
    }

    .event-alert-success {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #eaf8ef;
        color: #176b3c;
        border: 1px solid #d2eedc;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .event-pagination {
        padding: 17px 22px;
        border-top: 1px solid var(--event-border);
    }

    .event-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .event-pagination p {
        font-size: 12px;
        color: var(--event-muted);
    }

    .event-pagination svg {
        width: 17px;
        height: 17px;
    }

    @media(max-width: 1000px) {
        .event-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .event-filter .event-search {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 650px) {
        .event-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .event-page-header h1 {
            font-size: 21px;
        }

        .event-btn-primary {
            width: 100%;
        }

        .event-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .event-stat {
            padding: 15px;
        }

        .event-stat-icon {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
        }

        .event-stat-value {
            font-size: 23px;
        }

        .event-card-header {
            padding: 17px;
        }

        .event-filter {
            grid-template-columns: 1fr;
            padding: 14px;
        }

        .event-filter .event-search {
            grid-column: auto;
        }

        .event-filter-btn,
        .event-reset-btn {
            width: 100%;
        }

        .event-pagination {
            padding: 14px;
        }
    }

    /* Custom Wedding Events Pagination */
    .event-pagination {
        padding: 18px 22px;
        border-top: 1px solid var(--event-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .event-pagination-info {
        color: #78716c;
        font-size: 12px;
    }

    .event-pagination-info strong {
        color: #44403c;
    }

    .event-pagination-nav {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .event-page-numbers {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .event-page-link,
    .event-page-number {
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #e8e1d6;
        border-radius: 8px;
        background: #fff;
        color: #78501b;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .event-page-link:hover,
    .event-page-number:hover {
        background: #f8eddc;
        border-color: #d8bd91;
        color: #8a5a16;
    }

    .event-page-number.is-active {
        background: #b7791f;
        color: #fff;
        border-color: #b7791f;
    }

    .event-page-link.is-disabled {
        color: #b8b1a8;
        background: #faf9f6;
        cursor: not-allowed;
    }

    @media(max-width: 650px) {
        .event-pagination {
            align-items: flex-start;
            flex-direction: column;
            padding: 15px;
        }

        .event-pagination-nav {
            width: 100%;
            justify-content: space-between;
            gap: 6px;
        }

        .event-page-link {
            padding: 0 8px;
        }
    }

</style>
@endpush

@section('content')

<div class="event-page">

    <div class="event-page-header">
        <div>
            <h1>Wedding Events</h1>
            <p class="event-page-subtitle">
                គ្រប់គ្រងកម្មវិធី និងកាលវិភាគអាពាហ៍ពិពាហ៍
            </p>
        </div>

        <a href="{{ route('admin.events.create') }}" class="event-btn-primary">
            <span>＋</span> Add New Event
        </a>
    </div>

    @if(session('success'))
        <div class="event-alert-success">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    <div class="event-stats">

        <div class="event-stat">
            <div class="event-stat-icon">📅</div>
            <div>
                <div class="event-stat-label">Total Events</div>
                <div class="event-stat-value">{{ $totalEvents }}</div>
            </div>
        </div>

        <div class="event-stat">
            <div class="event-stat-icon">✓</div>
            <div>
                <div class="event-stat-label">Published Events</div>
                <div class="event-stat-value">{{ $publishedEvents }}</div>
            </div>
        </div>

        <div class="event-stat">
            <div class="event-stat-icon">✎</div>
            <div>
                <div class="event-stat-label">Draft Events</div>
                <div class="event-stat-value">{{ $draftEvents }}</div>
            </div>
        </div>

    </div>

    <div class="event-card">

        <div class="event-card-header">
            <div>
                <h3 class="event-card-title">Wedding Event List</h3>
                <div class="event-card-caption">
                    Manage your wedding schedule and ceremonies
                </div>
            </div>
        </div>

        <form method="GET"
              action="{{ route('admin.events.index') }}"
              class="event-filter">

            <input
                type="search"
                name="search"
                class="event-input event-search"
                value="{{ $search }}"
                placeholder="Search event name or location..."
            >

            <select name="status" class="event-select">
                <option value="">All Status</option>
                <option value="published" @selected($status === 'published')>
                    Published
                </option>
                <option value="draft" @selected($status === 'draft')>
                    Draft
                </option>
            </select>

            <input
                type="date"
                name="event_date"
                class="event-input"
                value="{{ $eventDate }}"
                aria-label="Filter by event date"
            >

            <button type="submit" class="event-filter-btn">
                <span>⌕</span> Search
            </button>

            <a href="{{ route('admin.events.index') }}" class="event-reset-btn">
                Reset
            </a>

        </form>

        <div class="event-table-wrap">
            <table class="event-table">
                <thead>
                    <tr>
                        <th style="width:55px;">#</th>
                        <th>Event Name</th>
                        <th>Date & Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td class="event-number">
                                {{ $event->id }}
                            </td>

                            <td>
                                <div class="event-title-km">
                                    {{ $event->title_km }}
                                </div>

                                <div class="event-title-en">
                                    {{ $event->title_en ?: '—' }}
                                </div>
                            </td>

                            <td>
                                <div class="event-date">
                                    {{ $event->starts_at?->format('d M Y') ?? '—' }}
                                </div>

                                <div class="event-time">
                                    {{ $event->starts_at?->format('h:i A') ?? '' }}
                                </div>
                            </td>

                            <td>
                                <div class="event-location">
                                    {{ $event->location ?: '—' }}
                                </div>
                            </td>

                            <td>
                                @if($event->is_published)
                                    <span class="event-status event-status-published">
                                        <span class="event-status-dot"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="event-status event-status-draft">
                                        <span class="event-status-dot"></span>
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="event-actions">

                                    <a class="event-action event-action-view"
                                       href="{{ route('admin.events.show', $event) }}">
                                        View
                                    </a>

                                    <a class="event-action event-action-edit"
                                       href="{{ route('admin.events.edit', $event) }}">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.events.destroy', $event) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this event?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="event-action event-action-delete">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="event-empty">
                                <div class="event-empty-icon">💍</div>
                                <strong>No Wedding Events Found</strong>
                                <p>
                                    មិនមានកម្មវិធីដែលត្រូវនឹងការស្វែងរកទេ។
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="event-pagination">
            <div class="event-pagination-info">
                Showing
                <strong>{{ $events->firstItem() ?? 0 }}</strong>
                to
                <strong>{{ $events->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $events->total() }}</strong>
                results
            </div>

            @if($events->hasPages())
                <nav class="event-pagination-nav" aria-label="Event pagination">
                    @if($events->onFirstPage())
                        <span class="event-page-link is-disabled">‹ Previous</span>
                    @else
                        <a class="event-page-link"
                           href="{{ $events->previousPageUrl() }}">
                            ‹ Previous
                        </a>
                    @endif

                    <div class="event-page-numbers">
                        @for($page = 1; $page <= $events->lastPage(); $page++)
                            @if($page === $events->currentPage())
                                <span class="event-page-number is-active"
                                      aria-current="page">{{ $page }}</span>
                            @else
                                <a class="event-page-number"
                                   href="{{ $events->url($page) }}">{{ $page }}</a>
                            @endif
                        @endfor
                    </div>

                    @if($events->hasMorePages())
                        <a class="event-page-link"
                           href="{{ $events->nextPageUrl() }}">
                            Next ›
                        </a>
                    @else
                        <span class="event-page-link is-disabled">Next ›</span>
                    @endif
                </nav>
            @endif
        </div>

    </div>

</div>

@endsection
