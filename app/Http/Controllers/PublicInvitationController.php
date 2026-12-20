<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Photo;
use App\Models\WeddingEvent;
use App\Models\WeddingSetting;
use Illuminate\Support\Str;

class PublicInvitationController extends Controller
{
    public function show(string $code)
    {
        // Normalize invitation code
        $code = strtoupper(trim($code));

        // Find guest
        $guest = Guest::where('invitation_code', $code)
            ->firstOrFail();

        // Public wedding settings
        $settings = WeddingSetting::where('is_public', true)
            ->pluck('setting_value', 'setting_key');

        // Published events
        $events = WeddingEvent::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->get();

        // Approved couple photos
        $basePhotos = Photo::query()
            ->whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved');

        // Cover photo
        $coverPhoto = (clone $basePhotos)
            ->where('is_cover', true)
            ->latest()
            ->first();

        // Featured photos
        $featuredPhotos = (clone $basePhotos)
            ->where('is_featured', true)
            ->latest()
            ->get();

        // All couple photos
        $couplePhotos = (clone $basePhotos)
            ->latest()
            ->get();

        return view('invitation.show', compact(
            'guest',
            'settings',
            'events',
            'couplePhotos',
            'coverPhoto',
            'featuredPhotos'
        ));
    }
}
