<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Photo;
use App\Models\WeddingEvent;
use App\Models\WeddingSetting;

class PublicInvitationController extends Controller
{
    public function show(string $code)
    {
        // Find guest by invitation code
        $guest = Guest::where(
            'invitation_code',
            strtoupper($code)
        )->firstOrFail();

        // Public wedding settings
        $settings = WeddingSetting::where('is_public', true)
            ->pluck('setting_value', 'setting_key');

        // Published wedding events
        $events = WeddingEvent::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->get();

        // Base query: approved couple photos uploaded by Admin
        $basePhotos = Photo::query()
            ->whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved');

        // All approved photos
        $couplePhotos = (clone $basePhotos)
            ->latest()
            ->get();

        // Cover photo
        $coverPhoto = (clone $basePhotos)
            ->where('is_cover', true)
            ->latest()
            ->first();

        // Featured gallery photos
        $featuredPhotos = (clone $basePhotos)
            ->where('is_featured', true)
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
