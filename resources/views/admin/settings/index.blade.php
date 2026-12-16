@extends('layouts.admin')

@section('title', 'Wedding Settings')

@push('styles')
<style>
    .settings-page {
        max-width: 1100px;
        margin: auto;
    }

    .settings-header {
        margin-bottom: 25px;
    }

    .settings-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: #292524;
    }

    .settings-header p {
        color: #78716c;
        font-size: 13px;
        margin-top: 6px;
    }

    .settings-card {
        background: white;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        padding-bottom: 15px;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        color: #292524;
    }

    .section-title small {
        display: block;
        color: #a8a29e;
        font-size: 12px;
        font-weight: 400;
        margin-top: 5px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #44403c;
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
        box-sizing: border-box;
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

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .settings-footer {
        display: flex;
        justify-content: flex-end;
        padding: 20px 0 35px;
    }

    .btn-save {
        background: #b7791f;
        color: white;
        padding: 13px 25px;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }

    .btn-save:hover {
        background: #996318;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .settings-card {
            padding: 18px;
        }

        .settings-header h1 {
            font-size: 20px;
        }
    }
</style>
@endpush

@section('content')

@php
    $getSetting = function ($key, $default = '') use ($settings) {
        return old(
            $key,
            $settings->get($key)?->setting_value ?? $default
        );
    };
@endphp

<div class="settings-page">

    <div class="settings-header">
        <h1>Wedding Settings</h1>
        <p>Manage wedding information | គ្រប់គ្រងព័ត៌មានអាពាហ៍ពិពាហ៍</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-success" style="background:#fee2e2;color:#991b1b;">
            Please check the form fields and try again.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        {{-- Groom Information --}}
        <div class="settings-card">

            <div class="section-title">
                Groom Information
                <small>ព័ត៌មានកូនកំលោះ</small>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Groom Name (Khmer)</label>
                    <input type="text" name="groom_name_km"
                        class="form-control"
                        value="{{ $getSetting('groom_name_km') }}"
                        placeholder="ឈ្មោះកូនកំលោះ">
                    @error('groom_name_km')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Groom Name (English)</label>
                    <input type="text" name="groom_name_en"
                        class="form-control"
                        value="{{ $getSetting('groom_name_en') }}"
                        placeholder="Groom full name">
                    @error('groom_name_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Bride Information --}}
        <div class="settings-card">

            <div class="section-title">
                Bride Information
                <small>ព័ត៌មានកូនក្រមុំ</small>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Bride Name (Khmer)</label>
                    <input type="text" name="bride_name_km"
                        class="form-control"
                        value="{{ $getSetting('bride_name_km') }}"
                        placeholder="ឈ្មោះកូនក្រមុំ">
                    @error('bride_name_km')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bride Name (English)</label>
                    <input type="text" name="bride_name_en"
                        class="form-control"
                        value="{{ $getSetting('bride_name_en') }}"
                        placeholder="Bride full name">
                    @error('bride_name_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Parents Information --}}
        <div class="settings-card">

            <div class="section-title">
                Parents Information
                <small>ព័ត៌មានមាតាបិតាទាំងសងខាង</small>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Groom's Father / ឪពុកកូនកំលោះ</label>
                    <input type="text" name="groom_father_name"
                        class="form-control"
                        value="{{ $getSetting('groom_father_name') }}"
                        placeholder="Father's name">
                    @error('groom_father_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Groom's Mother / ម្ដាយកូនកំលោះ</label>
                    <input type="text" name="groom_mother_name"
                        class="form-control"
                        value="{{ $getSetting('groom_mother_name') }}"
                        placeholder="Mother's name">
                    @error('groom_mother_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bride's Father / ឪពុកកូនក្រមុំ</label>
                    <input type="text" name="bride_father_name"
                        class="form-control"
                        value="{{ $getSetting('bride_father_name') }}"
                        placeholder="Father's name">
                    @error('bride_father_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Bride's Mother / ម្ដាយកូនក្រមុំ</label>
                    <input type="text" name="bride_mother_name"
                        class="form-control"
                        value="{{ $getSetting('bride_mother_name') }}"
                        placeholder="Mother's name">
                    @error('bride_mother_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Wedding Date and Venue --}}
        <div class="settings-card">

            <div class="section-title">
                Wedding Date & Venue
                <small>ថ្ងៃ និងទីតាំងរៀបអាពាហ៍ពិពាហ៍</small>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Wedding Date</label>
                    <input type="date" name="wedding_date"
                        class="form-control"
                        value="{{ $getSetting('wedding_date') }}">
                    @error('wedding_date')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Wedding Venue</label>
                    <input type="text" name="wedding_venue"
                        class="form-control"
                        value="{{ $getSetting('wedding_venue') }}"
                        placeholder="Wedding Hall, Phnom Penh">
                    @error('wedding_venue')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Google Maps URL</label>
                    <input type="url" name="google_maps_url"
                        class="form-control"
                        value="{{ $getSetting('google_maps_url') }}"
                        placeholder="https://maps.google.com/...">
                    @error('google_maps_url')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Contact Information --}}
        <div class="settings-card">

            <div class="section-title">
                Contact Information
                <small>ព័ត៌មានទំនាក់ទំនង</small>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" name="contact_phone"
                        class="form-control"
                        value="{{ $getSetting('contact_phone') }}"
                        placeholder="+855 XX XXX XXX">
                    @error('contact_phone')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Contact Phone 2 / លេខទូរស័ព្ទទី ២</label>
                    <input type="text" name="contact_phone_2"
                        class="form-control"
                        value="{{ $getSetting('contact_phone_2') }}"
                        placeholder="+855 XX XXX XXX">
                    @error('contact_phone_2')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Welcome Message --}}
        <div class="settings-card">

            <div class="section-title">
                Welcome Message
                <small>សារស្វាគមន៍ភ្ញៀវ</small>
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Welcome Message (Khmer)</label>
                    <textarea name="welcome_message_km"
                        class="form-control"
                        placeholder="សូមគោរពអញ្ជើញភ្ញៀវកិត្តិយស...">{{ $getSetting('welcome_message_km') }}</textarea>
                    @error('welcome_message_km')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Welcome Message (English)</label>
                    <textarea name="welcome_message_en"
                        class="form-control"
                        placeholder="Welcome to our wedding celebration...">{{ $getSetting('welcome_message_en') }}</textarea>
                    @error('welcome_message_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="settings-footer">
            <button type="submit" class="btn-save">
                Save Wedding Settings
            </button>
        </div>

    </form>

</div>

@endsection
