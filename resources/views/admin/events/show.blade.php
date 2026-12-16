@extends('layouts.admin')

@section('title', 'Wedding Event Details')

@push('styles')
<style>
    .details-page {
        max-width: 1000px;
        margin: auto;
    }

    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .details-header h1 {
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }

    .details-header p {
        color: #78716c;
        font-size: 13px;
        margin-top: 6px;
    }

    .details-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 28px;
        margin-bottom: 20px;
    }

    .event-title {
        font-size: 25px;
        font-weight: 800;
        color: #292524;
        margin-bottom: 8px;
    }

    .event-subtitle {
        font-size: 16px;
        color: #78716c;
    }

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 15px;
    }

    .published {
        background: #dcfce7;
        color: #15803d;
    }

    .draft {
        background: #fef3c7;
        color: #b45309;
    }

    .section-title {
        font-size: 15px;
        font-weight: 800;
        border-bottom: 1px solid #eee;
        padding-bottom: 14px;
        margin-bottom: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }

    .info-label {
        color: #78716c;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 700;
        color: #292524;
        overflow-wrap: anywhere;
    }

    .description {
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
        color: #44403c;
    }

    .actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .btn-edit {
        background: #b7791f;
        color: white;
    }

    .btn-back {
        background: #f5f5f4;
        color: #57534e;
    }

    @media(max-width: 650px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .details-card {
            padding: 18px;
        }

        .details-header h1 {
            font-size: 20px;
        }
    }

    /* WEDDING EVENTS FULL WIDTH RESPONSIVE DESIGN */

    .details-page,
    .form-page {
        width: 100%;
        max-width: none;
        min-width: 0;
        margin: 0;
        box-sizing: border-box;
    }

    .details-page *,
    .form-page * {
        box-sizing: border-box;
    }

    .details-header,
    .form-header {
        width: 100%;
        margin-bottom: 24px;
    }

    .details-header h1,
    .form-header h1 {
        color: #292524;
        font-size: clamp(21px, 2vw, 27px);
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .details-card,
    .form-card {
        width: 100%;
        background: #fff;
        border: 1px solid #eee8df;
        border-radius: 15px;
        box-shadow: 0 3px 14px rgba(50, 35, 15, .035);
        padding: clamp(20px, 2.5vw, 32px);
        margin-bottom: 20px;
    }

    .details-page .event-title {
        font-size: clamp(23px, 2.5vw, 32px);
        line-height: 1.5;
        overflow-wrap: anywhere;
        color: #8a5a16;
    }

    .details-page .event-subtitle {
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .details-page .info-grid,
    .form-page .form-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 28px;
    }

    .details-page .info-grid > div,
    .form-page .form-group {
        min-width: 0;
    }

    .details-page .info-value,
    .details-page .description {
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .details-page .section-title,
    .form-page .form-section-title {
        color: #8a5a16;
        border-color: #eee5d8;
        line-height: 1.6;
    }

    .details-page .status {
        display: inline-flex;
        align-items: center;
        margin-top: 16px;
        padding: 7px 14px;
        border-radius: 30px;
    }

    .details-page .actions {
        gap: 10px;
    }

    .details-page .btn,
    .form-page .btn {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 20px;
        border-radius: 9px;
        transition: .2s ease;
    }

    .details-page .btn-edit,
    .form-page .btn-save {
        background: #b7791f;
        color: #fff;
    }

    .details-page .btn-edit:hover,
    .form-page .btn-save:hover {
        background: #8a5a16;
        transform: translateY(-1px);
    }

    .details-page .btn-back,
    .form-page .btn-cancel {
        background: #f7f4ee;
        color: #57534e;
        border: 1px solid #eee5d8;
    }

    .form-page .form-group {
        margin-bottom: 4px;
    }

    .form-page .form-group label {
        color: #44403c;
        line-height: 1.6;
    }

    .form-page .form-control {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 45px;
        box-sizing: border-box;
        border-color: #e8e1d6;
        border-radius: 9px;
        color: #292524;
    }

    .form-page textarea.form-control {
        min-height: 115px;
        line-height: 1.7;
    }

    .form-page .publish-box {
        min-height: 48px;
        background: #fffaf1;
        border-color: #eee2cf;
    }

    .form-page .form-actions {
        flex-wrap: wrap;
        align-items: center;
    }

    @media (max-width: 900px) {
        .details-page .info-grid,
        .form-page .form-grid {
            gap: 18px;
        }
    }

    @media (max-width: 650px) {
        .details-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .details-header .actions {
            width: 100%;
        }

        .details-header .actions .btn {
            flex: 1;
        }

        .details-page .info-grid,
        .form-page .form-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .details-card,
        .form-card {
            padding: 18px;
            border-radius: 12px;
        }

        .form-page .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .form-page .form-actions .btn {
            width: 100%;
        }

        .details-page .section-title,
        .form-page .form-section-title {
            font-size: 14px;
        }
    }

</style>
@endpush

@section('content')
<div class="details-page">

    <div class="details-header">
        <div>
            <h1>Wedding Event Details</h1>
            <p>ព័ត៌មានលម្អិតអំពីកម្មវិធីអាពាហ៍ពិពាហ៍</p>
        </div>

        <div class="actions">
            <a href="{{ route('admin.events.index') }}" class="btn btn-back">
                ← Back
            </a>

            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-edit">
                ✎ Edit Event
            </a>
        </div>
    </div>

    <div class="details-card">
        <div class="event-title">{{ $event->title_km }}</div>

        <div class="event-subtitle">
            {{ $event->title_en ?: 'No English title' }}
        </div>

        <span class="status {{ $event->is_published ? 'published' : 'draft' }}">
            {{ $event->is_published ? 'Published' : 'Draft' }}
        </span>
    </div>

    <div class="details-card">
        <div class="section-title">
            Event Information | ព័ត៌មានកម្មវិធី
        </div>

        <div class="info-grid">
            <div>
                <div class="info-label">Event Name (Khmer)</div>
                <div class="info-value">{{ $event->title_km }}</div>
            </div>

            <div>
                <div class="info-label">Event Name (English)</div>
                <div class="info-value">{{ $event->title_en ?: '-' }}</div>
            </div>
        </div>

        <div style="margin-top:25px;">
            <div class="info-label">Description (Khmer)</div>
            <div class="description">
                {{ $event->description_km ?: 'មិនទាន់មានការពិពណ៌នា' }}
            </div>
        </div>

        <div style="margin-top:25px;">
            <div class="info-label">Description (English)</div>
            <div class="description">
                {{ $event->description_en ?: 'No description available' }}
            </div>
        </div>
    </div>

    <div class="details-card">
        <div class="section-title">
            Schedule & Location | កាលវិភាគ និងទីតាំង
        </div>

        <div class="info-grid">
            <div>
                <div class="info-label">Start Date & Time</div>
                <div class="info-value">
                    {{ $event->starts_at ? $event->starts_at->format('d M Y, h:i A') : '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">End Date & Time</div>
                <div class="info-value">
                    {{ $event->ends_at ? $event->ends_at->format('d M Y, h:i A') : '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Location</div>
                <div class="info-value">{{ $event->location ?: '-' }}</div>
            </div>

            <div>
                <div class="info-label">Sort Order</div>
                <div class="info-value">{{ $event->sort_order }}</div>
            </div>
        </div>
    </div>

    <div class="details-card">
        <div class="section-title">System Information</div>

        <div class="info-grid">
            <div>
                <div class="info-label">Created At</div>
                <div class="info-value">
                    {{ $event->created_at?->format('d M Y, h:i A') ?? '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Last Updated</div>
                <div class="info-value">
                    {{ $event->updated_at?->format('d M Y, h:i A') ?? '-' }}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
