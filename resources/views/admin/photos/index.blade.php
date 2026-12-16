@extends('layouts.admin')

@section('title', 'Couple Gallery')

@section('content')
<style>
    .gallery-page { color:#292524; }
    .gallery-heading {
        display:flex; justify-content:space-between;
        align-items:center; flex-wrap:wrap; gap:15px;
        margin-bottom:24px;
    }
    .gallery-heading h1 { font-size:25px; font-weight:750; margin:0; }
    .gallery-heading p { color:#78716c; margin:5px 0 0; }
    .gallery-btn {
        display:inline-flex; align-items:center; justify-content:center;
        gap:7px; border:0; border-radius:9px;
        padding:10px 15px; font-size:13px; font-weight:650;
        text-decoration:none; cursor:pointer;
    }
    .btn-gold { background:#b7791f; color:#fff; }
    .btn-gold:hover { background:#986117; color:#fff; }
    .btn-light { background:#f5f0e8; color:#71501f; }
    .btn-green { background:#dcfce7; color:#166534; }
    .btn-red { background:#fee2e2; color:#991b1b; }
    .gallery-stats {
        display:grid; grid-template-columns:repeat(3,1fr);
        gap:15px; margin-bottom:22px;
    }
    .gallery-stat {
        background:#fff; border:1px solid #eee5d7;
        border-radius:14px; padding:19px;
    }
    .gallery-stat span { color:#78716c; font-size:13px; }
    .gallery-stat strong {
        display:block; font-size:28px; margin-top:7px; color:#80551c;
    }
    .gallery-toolbar {
        display:flex; flex-wrap:wrap; gap:10px;
        background:#fff; padding:15px;
        border:1px solid #eee5d7; border-radius:13px;
        margin-bottom:20px;
    }
    .gallery-toolbar input, .gallery-toolbar select {
        border:1px solid #e7e0d5; border-radius:9px;
        padding:10px 12px; min-width:160px;
        background:#fff;
    }
    .gallery-grid {
        display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
        gap:18px;
    }
    .gallery-card {
        background:#fff; border:1px solid #eee5d7;
        border-radius:14px; overflow:hidden;
    }
    .gallery-image-wrap { position:relative; background:#f5f0e8; }
    .gallery-image {
        display:block; width:100%; height:230px;
        object-fit:cover;
    }
    .gallery-badges {
        position:absolute; top:12px; left:12px;
        display:flex; flex-wrap:wrap; gap:6px;
    }
    .gallery-badge {
        border-radius:20px; padding:5px 9px;
        font-size:10px; font-weight:750;
        background:rgba(255,255,255,.95);
        color:#71501f;
    }
    .badge-featured { background:#fef3c7; color:#92400e; }
    .badge-cover { background:#dcfce7; color:#166534; }
    .gallery-body { padding:15px; }
    .gallery-caption { font-weight:700; margin-bottom:7px; }
    .gallery-meta { font-size:12px; color:#78716c; margin-bottom:13px; }
    .gallery-actions { display:flex; flex-wrap:wrap; gap:7px; }
    .gallery-actions form { margin:0; }
    .gallery-empty {
        grid-column:1/-1; background:#fff;
        border:1px dashed #d6c8b5; border-radius:14px;
        padding:55px 20px; text-align:center; color:#78716c;
    }
    .gallery-alert {
        padding:12px 15px; border-radius:9px;
        margin-bottom:18px; background:#dcfce7; color:#166534;
    }
    .gallery-pagination { margin-top:22px; }
    @media(max-width:900px) {
        .gallery-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media(max-width:600px) {
        .gallery-grid { grid-template-columns:1fr; }
        .gallery-stats { grid-template-columns:1fr; }
        .gallery-heading h1 { font-size:21px; }
        .gallery-image { height:250px; }
        .gallery-toolbar input, .gallery-toolbar select { width:100%; }
    }
</style>

<div class="gallery-page">

    <div class="gallery-heading">
        <div>
            <h1>Couple Gallery</h1>
            <p>Manage groom, bride and couple wedding photos.</p>
        </div>

        <a href="{{ route('admin.photos.create') }}" class="gallery-btn btn-gold">
            + Upload Photos
        </a>
    </div>

    @if(session('success'))
        <div class="gallery-alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="gallery-alert" style="background:#fee2e2;color:#991b1b;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="gallery-stats">
        <div class="gallery-stat">
            <span>Total Couple Photos</span>
            <strong>{{ $totalPhotos }}</strong>
        </div>
        <div class="gallery-stat">
            <span>Featured Photos</span>
            <strong>{{ $featuredPhotos }}</strong>
        </div>
        <div class="gallery-stat">
            <span>Cover Photos</span>
            <strong>{{ $coverPhoto }}</strong>
        </div>
    </div>

    <form method="GET"
          action="{{ route('admin.photos.index') }}"
          class="gallery-toolbar">

        <input type="text"
               name="search"
               placeholder="Search caption..."
               value="{{ request('search') }}">

        <select name="album">
            <option value="">All Albums</option>
            @foreach(['Pre-Wedding', 'Wedding Day', 'Couple'] as $album)
                <option value="{{ $album }}"
                    @selected(request('album') === $album)>
                    {{ $album }}
                </option>
            @endforeach
        </select>

        <select name="featured">
            <option value="">All Photos</option>
            <option value="1" @selected(request('featured') === '1')>
                Featured Only
            </option>
        </select>

        <select name="cover">
            <option value="">All Cover Status</option>
            <option value="1" @selected(request('cover') === '1')>
                Cover Only
            </option>
        </select>

        <button type="submit" class="gallery-btn btn-gold">Filter</button>
        <a href="{{ route('admin.photos.index') }}" class="gallery-btn btn-light">
            Reset
        </a>
    </form>

    <div class="gallery-grid">
        @forelse($photos as $photo)
            <div class="gallery-card">

                <div class="gallery-image-wrap">
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                       target="_blank" rel="noopener">
                        <img
                            class="gallery-image"
                            src="{{ \Illuminate\Support\Facades\Storage::url($photo->file_path) }}"
                            alt="{{ $photo->caption ?: 'Couple Photo' }}"
                            loading="lazy">
                    </a>

                    <div class="gallery-badges">
                        @if($photo->is_cover)
                            <span class="gallery-badge badge-cover">COVER</span>
                        @endif

                        @if($photo->is_featured)
                            <span class="gallery-badge badge-featured">FEATURED</span>
                        @endif
                    </div>
                </div>

                <div class="gallery-body">
                    <div class="gallery-caption">
                        {{ $photo->caption ?: 'Beautiful Couple Photo' }}
                    </div>

                    <div class="gallery-meta">
                        Album: {{ $photo->album ?: 'Couple' }}<br>
                        Uploaded: {{ $photo->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </div>

                    <div class="gallery-actions">

                        <a href="{{ route('admin.photos.edit', $photo) }}"
                           class="gallery-btn btn-light">
                            Edit
                        </a>

                        @if(!$photo->is_featured)
                            <form method="POST"
                                  action="{{ route('admin.photos.featured', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="gallery-btn btn-green">
                                    Set Featured
                                </button>
                            </form>
                        @else
                            <form method="POST"
                                  action="{{ route('admin.photos.featured', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="gallery-btn btn-light">
                                    Remove Featured
                                </button>
                            </form>
                        @endif

                        @if(!$photo->is_cover)
                            <form method="POST"
                                  action="{{ route('admin.photos.cover', $photo) }}"
                                  onsubmit="return confirm('Set this photo as the wedding cover?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="gallery-btn btn-green">
                                    Set Cover
                                </button>
                            </form>
                        @endif

                        <form method="POST"
                              action="{{ route('admin.photos.destroy', $photo) }}"
                              onsubmit="return confirm('Are you sure you want to delete this couple photo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="gallery-btn btn-red">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @empty
            <div class="gallery-empty">
                <div style="font-size:42px;margin-bottom:10px;">📷</div>
                <strong>No Couple Photos Yet</strong>
                <p class="mb-3">Upload groom, bride or couple photos to get started.</p>
                <a href="{{ route('admin.photos.create') }}" class="gallery-btn btn-gold">
                    Upload First Photos
                </a>
            </div>
        @endforelse
    </div>

    <div class="gallery-pagination">
        {{ $photos->links() }}
    </div>

</div>
@endsection
