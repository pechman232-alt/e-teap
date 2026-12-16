<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\WeddingEvent;
use App\Models\WeddingSetting;

class WeddingHomeController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        // Optional guest name from a personalized link such as /?to=Mr.%20Dara#home.
        $inviteeName = trim((string) $request->query('to', ''));
        $inviteeName = $inviteeName !== '' ? mb_substr($inviteeName, 0, 255) : null;
        // Public wedding settings only
        $settings = WeddingSetting::where('is_public', true)
            ->pluck('setting_value', 'setting_key');

        // Published wedding events
        $events = WeddingEvent::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->get();

        // Admin-uploaded couple photos only
        $couplePhotos = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->latest()
            ->get();

        // Cover photo
        $coverPhoto = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->where('is_cover', true)
            ->first();

        // Featured photos
        $featuredPhotos = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->where('is_featured', true)
            ->latest()
            ->get();

        return view('wedding.home', compact(
            'settings',
            'events',
            'couplePhotos',
            'coverPhoto',
            'featuredPhotos',
            'inviteeName'
        ));
    }
}
