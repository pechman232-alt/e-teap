<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PhotoController extends Controller
{
    private const ALBUMS = [
        'Pre-Wedding',
        'Wedding Day',
        'Couple',
    ];

    /**
     * Only photos uploaded by Admin belong to Couple Gallery.
     * Legacy guest photos remain untouched.
     */
    private function couplePhotos()
    {
        return Photo::query()
            ->whereNull('telegram_user_id')
            ->whereNull('guest_id');
    }

    /**
     * Prevent admin gallery actions from modifying guest photos.
     */
    private function ensureCouplePhoto(Photo $photo): void
    {
        abort_unless(
            $photo->telegram_user_id === null &&
            $photo->guest_id === null,
            404
        );
    }

    public function index(Request $request)
    {
        $baseQuery = $this->couplePhotos();

        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where('caption', 'like', "%{$search}%");
        }

        if (
            $request->filled('album') &&
            in_array($request->input('album'), self::ALBUMS, true)
        ) {
            $query->where('album', $request->input('album'));
        }

        if ($request->input('featured') === '1') {
            $query->where('is_featured', true);
        }

        if ($request->input('cover') === '1') {
            $query->where('is_cover', true);
        }

        $photos = $query
            ->orderByDesc('is_cover')
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalPhotos = (clone $baseQuery)->count();

        $featuredPhotos = (clone $baseQuery)
            ->where('is_featured', true)
            ->count();

        $coverPhoto = (clone $baseQuery)
            ->where('is_cover', true)
            ->count();

        return view('admin.photos.index', compact(
            'photos',
            'totalPhotos',
            'featuredPhotos',
            'coverPhoto'
        ));
    }

    public function create()
    {
        $albums = self::ALBUMS;

        return view('admin.photos.create', compact('albums'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:30'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'caption' => ['nullable', 'string', 'max:255'],
            'album' => ['required', Rule::in(self::ALBUMS)],
        ]);

        $uploadedCount = 0;

        foreach ($request->file('images') as $image) {
            $path = $image->store('couple-gallery', 'public');

            Photo::create([
                'file_path' => $path,
                'caption' => $validated['caption'] ?? null,
                'album' => $validated['album'],
                'is_featured' => false,
                'is_cover' => false,
                'status' => 'approved',
                'reviewed_at' => now(),
            ]);

            $uploadedCount++;
        }

        return redirect()
            ->route('admin.photos.index')
            ->with(
                'success',
                "{$uploadedCount} couple photos uploaded successfully!"
            );
    }

    public function edit(Photo $photo)
    {
        $this->ensureCouplePhoto($photo);

        $albums = self::ALBUMS;

        return view('admin.photos.edit', compact(
            'photo',
            'albums'
        ));
    }

    public function update(Request $request, Photo $photo)
    {
        $this->ensureCouplePhoto($photo);

        $validated = $request->validate([
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'caption' => ['nullable', 'string', 'max:255'],
            'album' => ['required', Rule::in(self::ALBUMS)],
            'is_featured' => ['nullable', 'boolean'],
            'is_cover' => ['nullable', 'boolean'],
        ]);

        $newPath = null;

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')
                ->store('couple-gallery', 'public');
        }

        $isCover = $request->boolean('is_cover');

        if ($isCover) {
            $this->couplePhotos()
                ->where('id', '!=', $photo->id)
                ->update(['is_cover' => false]);
        }

        $oldPath = $photo->file_path;

        $photo->update([
            'file_path' => $newPath ?? $oldPath,
            'caption' => $validated['caption'] ?? null,
            'album' => $validated['album'],
            'is_featured' => $request->boolean('is_featured'),
            'is_cover' => $isCover,
            'status' => 'approved',
            'reviewed_at' => now(),
        ]);

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('success', 'Couple photo updated successfully!');
    }

    public function toggleFeatured(Photo $photo)
    {
        $this->ensureCouplePhoto($photo);

        $photo->update([
            'is_featured' => ! $photo->is_featured,
        ]);

        return back()->with(
            'success',
            'Featured photo updated successfully!'
        );
    }

    public function setCover(Photo $photo)
    {
        $this->ensureCouplePhoto($photo);

        $this->couplePhotos()
            ->where('id', '!=', $photo->id)
            ->update(['is_cover' => false]);

        $photo->update([
            'is_cover' => true,
        ]);

        return back()->with(
            'success',
            'Cover photo updated successfully!'
        );
    }

    public function destroy(Photo $photo)
    {
        $this->ensureCouplePhoto($photo);

        $path = $photo->file_path;

        $photo->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.photos.index')
            ->with('success', 'Couple photo deleted successfully!');
    }
}
