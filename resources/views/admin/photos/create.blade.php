@extends('layouts.admin')

@section('title', 'Upload Couple Photos')

@section('content')
<style>
    .couple-upload-page {
        max-width: 1050px;
        margin: 0 auto;
        color: #292524;
        padding-bottom: 35px;
    }

    .cu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .cu-header h1 {
        font-size: 25px;
        font-weight: 750;
        color: #80551c;
        margin: 0;
    }

    .cu-header p {
        color: #78716c;
        margin: 6px 0 0;
        font-size: 14px;
    }

    .cu-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border: 1px solid #e7dfd3;
        background: #fff;
        color: #57534e;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .cu-back:hover {
        background: #faf7f2;
        color: #80551c;
    }

    .cu-card {
        background: #fff;
        border: 1px solid #eee5d7;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 25px rgba(80, 55, 20, .045);
    }

    .cu-section-title {
        font-size: 16px;
        font-weight: 750;
        color: #80551c;
        margin: 0 0 6px;
    }

    .cu-section-description {
        font-size: 13px;
        color: #78716c;
        margin-bottom: 20px;
    }

    .cu-dropzone {
        position: relative;
        min-height: 235px;
        border: 2px dashed #dfbd83;
        border-radius: 15px;
        background: #fffcf7;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 30px 20px;
        cursor: pointer;
        transition: .2s ease;
    }

    .cu-dropzone:hover,
    .cu-dropzone.dragover {
        background: #fff7e9;
        border-color: #b7791f;
    }

    .cu-upload-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: #f7e8cc;
        color: #ae721c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        margin-bottom: 15px;
    }

    .cu-dropzone strong {
        font-size: 16px;
        color: #44403c;
        margin-bottom: 7px;
    }

    .cu-dropzone p {
        color: #78716c;
        font-size: 13px;
        margin: 0 0 15px;
    }

    .cu-browse {
        background: #b7791f;
        color: white;
        padding: 9px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
    }

    .cu-file-info {
        font-size: 12px;
        color: #a8a29e;
        margin-top: 14px;
    }

    .cu-file-input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
    }

    .cu-preview-section {
        margin-top: 25px;
        display: none;
    }

    .cu-preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .cu-preview-header strong {
        font-size: 14px;
        color: #44403c;
    }

    .cu-count {
        background: #f7e8cc;
        color: #80551c;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .cu-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .cu-preview-item {
        min-width: 0;
        border: 1px solid #eee5d7;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .cu-preview-item img {
        display: block;
        width: 100%;
        height: 145px;
        object-fit: cover;
        background: #f5f0e8;
    }

    .cu-preview-name {
        padding: 9px 10px;
        font-size: 11px;
        color: #57534e;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .cu-divider {
        border: 0;
        border-top: 1px solid #eee7dc;
        margin: 28px 0;
    }

    .cu-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .cu-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #57534e;
        margin-bottom: 9px;
    }

    .cu-required {
        color: #dc2626;
    }

    .cu-control {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 11px 13px;
        border: 1px solid #e7dfd3;
        border-radius: 10px;
        background: #fff;
        color: #44403c;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
    }

    .cu-control:focus {
        border-color: #c28a36;
        box-shadow: 0 0 0 3px rgba(183, 121, 31, .10);
    }

    .cu-note {
        margin-top: 20px;
        padding: 13px 15px;
        background: #fffbf3;
        border: 1px solid #f1e3c8;
        border-radius: 10px;
        color: #80602d;
        font-size: 12px;
        line-height: 1.7;
    }

    .cu-note strong {
        color: #80551c;
    }

    .cu-errors {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
        padding: 13px 17px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .cu-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 27px;
        padding-top: 20px;
        border-top: 1px solid #eee7dc;
    }

    .cu-btn {
        min-height: 44px;
        padding: 11px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        border: 0;
    }

    .cu-btn-cancel {
        background: #fff;
        border: 1px solid #e7dfd3;
        color: #57534e;
    }

    .cu-btn-upload {
        background: #b7791f;
        color: #fff;
    }

    .cu-btn-upload:hover {
        background: #986117;
        color: #fff;
    }

    .cu-btn-upload:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    @media(max-width: 850px) {
        .cu-preview-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .cu-card { padding: 18px; }
        .cu-header h1 { font-size: 21px; }
        .cu-form-grid { grid-template-columns: 1fr; }
        .cu-preview-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cu-preview-item img { height: 130px; }
        .cu-dropzone { min-height: 210px; }
        .cu-footer { flex-direction: column-reverse; }
        .cu-footer .cu-btn { width: 100%; }
    }
</style>

<div class="couple-upload-page">

    <div class="cu-header">
        <div>
            <h1>Upload Couple Photos</h1>
            <p>Add groom and bride photos to your wedding gallery.</p>
        </div>

        <a href="{{ route('admin.photos.index') }}" class="cu-back">
            ← Back to Gallery
        </a>
    </div>

    @if($errors->any())
        <div class="cu-errors">
            <strong>Please check the following:</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="coupleUploadForm"
        action="{{ route('admin.photos.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="cu-card">

            <h3 class="cu-section-title">Photo Information</h3>
            <p class="cu-section-description">
                Select photos and organize them into your wedding gallery.
            </p>

            <div class="cu-field">
                <label>
                    Select Photos <span class="cu-required">*</span>
                </label>

                <label class="cu-dropzone" id="dropzone" for="images">
                    <div class="cu-upload-icon">☁</div>
                    <strong>Drag & Drop Photos Here</strong>
                    <p>or select photos from your device</p>
                    <span class="cu-browse">Browse Photos</span>
                    <span class="cu-file-info">
                        JPG, JPEG, PNG, WEBP · Maximum 5MB each · Up to 30 photos
                    </span>
                </label>

                <input
                    type="file"
                    name="images[]"
                    id="images"
                    class="cu-file-input"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    multiple
                    required
                >
            </div>

            <div class="cu-preview-section" id="previewSection">
                <div class="cu-preview-header">
                    <strong>Selected Photos Preview</strong>
                    <span class="cu-count" id="photoCount">0 Photos</span>
                </div>

                <div class="cu-preview-grid" id="previewGrid"></div>
            </div>

            <hr class="cu-divider">

            <div class="cu-form-grid">

                <div class="cu-field">
                    <label for="album">
                        Photo Album <span class="cu-required">*</span>
                    </label>

                    <select
                        name="album"
                        id="album"
                        class="cu-control"
                        required
                    >
                        <option value="">Select Album</option>
                        @foreach($albums as $album)
                            <option value="{{ $album }}"
                                @selected(old('album') === $album)>
                                {{ $album }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="cu-field">
                    <label for="caption">Photo Caption</label>

                    <input
                        type="text"
                        name="caption"
                        id="caption"
                        class="cu-control"
                        maxlength="255"
                        value="{{ old('caption') }}"
                        placeholder="Enter photo caption (optional)"
                    >
                </div>

            </div>

            <div class="cu-note">
                <strong>Note:</strong>
                Featured and Cover photos can be selected individually
                after uploading from the Couple Gallery.
            </div>

            <div class="cu-footer">
                <a href="{{ route('admin.photos.index') }}"
                   class="cu-btn cu-btn-cancel">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="cu-btn cu-btn-upload"
                    id="uploadButton"
                >
                    ↑ Upload Photos
                </button>
            </div>

        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const dropzone = document.getElementById('dropzone');
    const previewSection = document.getElementById('previewSection');
    const previewGrid = document.getElementById('previewGrid');
    const photoCount = document.getElementById('photoCount');
    const form = document.getElementById('coupleUploadForm');
    const uploadButton = document.getElementById('uploadButton');

    let objectUrls = [];

    function clearPreview() {
        objectUrls.forEach(url => URL.revokeObjectURL(url));
        objectUrls = [];
        previewGrid.innerHTML = '';
    }

    function showFiles(files) {
        clearPreview();

        const validFiles = Array.from(files);

        if (validFiles.length > 30) {
            alert('You can upload a maximum of 30 photos at once.');
            input.value = '';
            previewSection.style.display = 'none';
            return;
        }

        for (const file of validFiles) {
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Invalid file type: ' + file.name);
                input.value = '';
                previewSection.style.display = 'none';
                clearPreview();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert(file.name + ' is larger than 5MB.');
                input.value = '';
                previewSection.style.display = 'none';
                clearPreview();
                return;
            }
        }

        if (validFiles.length === 0) {
            previewSection.style.display = 'none';
            return;
        }

        validFiles.forEach(file => {
            const url = URL.createObjectURL(file);
            objectUrls.push(url);

            const item = document.createElement('div');
            item.className = 'cu-preview-item';

            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Photo preview';

            const name = document.createElement('div');
            name.className = 'cu-preview-name';
            name.textContent = file.name;

            item.appendChild(img);
            item.appendChild(name);
            previewGrid.appendChild(item);
        });

        photoCount.textContent = validFiles.length + ' Photos';
        previewSection.style.display = 'block';
    }

    input.addEventListener('change', function () {
        showFiles(input.files);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', function (event) {
        const files = Array.from(event.dataTransfer.files);

        const transfer = new DataTransfer();
        files.forEach(file => transfer.items.add(file));
        input.files = transfer.files;

        showFiles(input.files);
    });

    form.addEventListener('submit', function (event) {
        if (!input.files.length) {
            event.preventDefault();
            alert('Please select at least one photo.');
            return;
        }

        if (!document.getElementById('album').value) {
            event.preventDefault();
            alert('Please select a photo album.');
            return;
        }

        uploadButton.disabled = true;
        uploadButton.textContent = 'Uploading Photos...';
    });
});
</script>
@endsection
