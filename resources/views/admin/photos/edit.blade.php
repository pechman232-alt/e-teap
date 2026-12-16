@extends('layouts.admin')

@section('title', 'Edit Couple Photo')

@section('content')
<style>
    .edit-container { max-width: 950px; margin: 0 auto; }
    .edit-card {
        background: #fff;
        border: 1px solid #eee5d7;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(0,0,0,.04);
    }
    .edit-heading { color: #80551c; font-weight: 700; }
    .form-label { font-weight: 600; color: #5d482b; }
    .form-control, .form-select {
        border-radius: 10px;
        padding: 11px 13px;
        border: 1px solid #e6dccb;
    }
    .current-photo {
        width: 100%;
        max-height: 420px;
        object-fit: contain;
        border-radius: 14px;
        background: #fffaf1;
        border: 1px solid #eee5d7;
    }
    .gold-btn {
        background: #b7791f;
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
    }
    .gold-btn:hover { background: #986117; color: #fff; }
    .back-btn {
        border: 1px solid #ddd;
        color: #555;
        padding: 12px 22px;
        border-radius: 10px;
        text-decoration: none;
    }
    .option-box {
        background: #fffaf1;
        border: 1px solid #eee5d7;
        border-radius: 12px;
        padding: 16px;
    }
    @media(max-width:576px) {
        .edit-card { padding: 18px; }
    }
</style>

<div class="edit-container">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="edit-heading mb-1">Edit Couple Photo</h3>
            <p class="text-muted mb-0">Update your wedding gallery photo information.</p>
        </div>

        <a href="{{ route('admin.photos.index') }}" class="back-btn">
            ← Back to Gallery
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Please check the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.photos.update', $photo) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="edit-card">

            <h5 class="edit-heading mb-4">Current Photo</h5>

            <div class="mb-4">
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                    alt="{{ $photo->caption ?? 'Couple Photo' }}"
                    class="current-photo"
                >
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Replace Photo (Optional)</label>
                <input
                    type="file"
                    name="image"
                    id="image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                >
                <small class="text-muted">JPG, JPEG, PNG, WEBP · Maximum 5MB</small>

                <div class="mt-3" id="newPreviewContainer" style="display:none;">
                    <label class="form-label">New Photo Preview</label>
                    <img id="newPreview" class="current-photo" alt="New photo preview">
                </div>
            </div>

            <hr class="my-4">

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="album" class="form-label">Photo Album *</label>

                    <select name="album" id="album" class="form-select" required>
                        @foreach ($albums as $album)
                            <option value="{{ $album }}"
                                @selected(old('album', $photo->album) === $album)>
                                {{ $album }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="caption" class="form-label">Caption</label>

                    <input
                        type="text"
                        name="caption"
                        id="caption"
                        class="form-control"
                        maxlength="255"
                        value="{{ old('caption', $photo->caption) }}"
                        placeholder="Enter photo caption"
                    >
                </div>

            </div>

            <div class="option-box mt-4">

                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        id="is_featured"
                        class="form-check-input"
                        @checked(old('is_featured', $photo->is_featured))
                    >
                    <label class="form-check-label fw-semibold" for="is_featured">
                        Featured Photo
                    </label>
                    <div class="small text-muted">
                        Highlight this photo in the wedding gallery.
                    </div>
                </div>

                <div class="form-check">
                    <input
                        type="checkbox"
                        name="is_cover"
                        value="1"
                        id="is_cover"
                        class="form-check-input"
                        @checked(old('is_cover', $photo->is_cover))
                    >
                    <label class="form-check-label fw-semibold" for="is_cover">
                        Set as Cover Photo
                    </label>
                    <div class="small text-muted">
                        Setting this photo as cover will replace the previous cover.
                    </div>
                </div>

            </div>

            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.photos.index') }}" class="back-btn">
                    Cancel
                </a>

                <button type="submit" class="gold-btn" id="saveButton">
                    Save Changes
                </button>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('image');
    const preview = document.getElementById('newPreview');
    const container = document.getElementById('newPreviewContainer');
    const saveButton = document.getElementById('saveButton');

    let previewUrl = null;

    input.addEventListener('change', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = input.files[0];

        if (!file) {
            container.style.display = 'none';
            return;
        }

        if (
            !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)
            || file.size > 5 * 1024 * 1024
        ) {
            alert('Please select a valid image smaller than 5MB.');
            input.value = '';
            container.style.display = 'none';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        container.style.display = 'block';
    });

    document.querySelector('form').addEventListener('submit', function () {
        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';
    });
});
</script>
@endsection
