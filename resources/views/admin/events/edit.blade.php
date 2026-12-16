@extends('layouts.admin')

@section('title', 'Edit Wedding Event')

@push('styles')
<style>
    .form-page {
        max-width: 1000px;
        margin: auto;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        font-size: 24px;
        font-weight: 800;
    }

    .form-header p {
        color: #78716c;
        font-size: 13px;
        margin-top: 6px;
    }

    .form-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 28px;
    }

    .form-section-title {
        font-size: 15px;
        font-weight: 800;
        padding-bottom: 14px;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required {
        color: #dc2626;
    }

    .form-control {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #e7e5e4;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .form-control:focus {
        border-color: #b7791f;
        box-shadow: 0 0 0 3px rgba(183, 121, 31, .1);
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .error-text {
        color: #dc2626;
        font-size: 11px;
        margin-top: 6px;
    }

    .publish-box {
        background: #faf9f7;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .publish-box input {
        width: 17px;
        height: 17px;
        accent-color: #b7791f;
    }

    .publish-box label {
        margin: 0;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #eee;
        padding-top: 22px;
        margin-top: 25px;
    }

    .btn {
        padding: 12px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
        font-family: inherit;
    }

    .btn-save {
        background: #b7791f;
        color: white;
    }

    .btn-cancel {
        background: #f5f5f4;
        color: #57534e;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-card {
            padding: 18px;
        }

        .form-header h1 {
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

<div class="form-page">

    <div class="form-header">
        <h1>Edit Wedding Event</h1>
        <p>កែប្រែព័ត៌មាន និងកាលវិភាគកម្មវិធីអាពាហ៍ពិពាហ៍</p>
    </div>

    <form method="POST" action="{{ route('admin.events.update', $event) }}">
        @csrf
        @method('PUT')

        <div class="form-card">

            <div class="form-section-title">
                Event Information | ព័ត៌មានកម្មវិធី
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Event Name (Khmer) <span class="required">*</span></label>
                    <input type="text" name="title_km"
                           class="form-control"
                           value="{{ old('title_km', $event->title_km) }}"
                           placeholder="ឧ. ពិធីសូត្រមន្ត" required>
                    @error('title_km')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Event Name (English)</label>
                    <input type="text" name="title_en"
                           class="form-control"
                           value="{{ old('title_en', $event->title_en) }}"
                           placeholder="e.g. Blessing Ceremony">
                    @error('title_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description (Khmer)</label>
                    <textarea name="description_km" class="form-control"
                              placeholder="ពិពណ៌នាអំពីកម្មវិធី...">{{ old('description_km', $event->description_km) }}</textarea>
                    @error('description_km')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Description (English)</label>
                    <textarea name="description_en" class="form-control"
                              placeholder="Event description...">{{ old('description_en', $event->description_en) }}</textarea>
                    @error('description_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-section-title" style="margin-top:10px;">
                Schedule & Location | កាលវិភាគ និងទីតាំង
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Start Date & Time</label>
                    <input type="datetime-local" name="starts_at"
                           class="form-control"
                           value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\\TH:i')) }}">
                    @error('starts_at')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>End Date & Time</label>
                    <input type="datetime-local" name="ends_at"
                           class="form-control"
                           value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\\TH:i')) }}">
                    @error('ends_at')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Location | ទីតាំង</label>
                    <input type="text" name="location"
                           class="form-control"
                           value="{{ old('location', $event->location) }}"
                           placeholder="e.g. Wedding Hall, Phnom Penh">
                    @error('location')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order"
                           class="form-control"
                           min="0" value="{{ old('sort_order', $event->sort_order) }}">
                    @error('sort_order')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Publish Status</label>
                    <div class="publish-box">
                        <input type="checkbox" name="is_published"
                               value="1" id="is_published"
                               {{ old('is_published', $event->is_published ? '1' : '0') == '1' ? 'checked' : '' }}>
                        <label for="is_published">
                            Publish this event
                        </label>
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('admin.events.index') }}" class="btn btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn btn-save">
                    Update Event
                </button>
            </div>

        </div>
    </form>

</div>

@endsection
