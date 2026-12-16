<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicRsvpController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'guest_side' => ['required', 'in:groom,bride'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'attendance' => ['required', 'in:yes,no'],
            'website' => ['nullable', 'prohibited'],
        ]);

        do {
            $invitationCode = 'WED-' . Str::upper(Str::random(8));
        } while (Guest::where('invitation_code', $invitationCode)->exists());

        Guest::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'guest_side' => $validated['guest_side'],
            'guest_count' => $validated['guest_count'],
            'rsvp_status' => $validated['attendance'] === 'yes'
                ? 'confirmed'
                : 'declined',
            'invitation_code' => $invitationCode,
        ]);

        return redirect()
            ->to(route('wedding.home') . '#rsvp')
            ->with('rsvp_success', true);
    }
}
