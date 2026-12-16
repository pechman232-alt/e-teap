<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Photo;
use App\Models\WeddingEvent;
use App\Models\WeddingSetting;
use Illuminate\Http\Request;

class WeddingHomeController extends Controller
{
    /**
     * General public wedding home page.
     * Keeps the existing ?to=Name link behavior for backward compatibility.
     */
    public function index(Request $request)
    {
        $inviteeName = trim((string) $request->query('to', ''));
        $inviteeName = $inviteeName !== '' ? mb_substr($inviteeName, 0, 255) : null;

        return view('wedding.home', array_merge(
            $this->publicWeddingData(),
            ['inviteeName' => $inviteeName]
        ));
    }

    /**
     * Individual public invitation addressed to one saved guest.
     * URL format: /invitation/{invitation_code}
     */
    public function invitation(string $code)
    {
        $guest = Guest::where('invitation_code', $code)->firstOrFail();

        return view('wedding.show', array_merge(
            $this->publicWeddingData(),
            ['guest' => $guest]
        ));
    }

    /**
     * Shared public wedding data used by both public invitation pages.
     */
    private function publicWeddingData(): array
    {
        $settings = WeddingSetting::where('is_public', true)
            ->pluck('setting_value', 'setting_key');

        $events = WeddingEvent::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->get();

        $couplePhotos = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->latest()
            ->get();

        $coverPhoto = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->where('is_cover', true)
            ->first();

        $featuredPhotos = Photo::whereNull('telegram_user_id')
            ->whereNull('guest_id')
            ->where('status', 'approved')
            ->where('is_featured', true)
            ->latest()
            ->get();

        return compact('settings', 'events', 'couplePhotos', 'coverPhoto', 'featuredPhotos');
    }
}
