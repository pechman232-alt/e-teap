<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('invitation_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('rsvp_status')) {
            $query->where('rsvp_status', $request->rsvp_status);
        }

        if ($request->filled('guest_side')) {
            $query->where('guest_side', $request->guest_side);
        }

        $guests = $query->latest()->paginate(10)->withQueryString();

        $totalGuests = Guest::count();
        $confirmedGuests = Guest::where('rsvp_status', 'confirmed')->sum('guest_count');
        $pendingGuests = Guest::where('rsvp_status', 'pending')->count();
        $declinedGuests = Guest::where('rsvp_status', 'declined')->count();

        return view('admin.guests.index', compact(
            'guests',
            'totalGuests',
            'confirmedGuests',
            'pendingGuests',
            'declinedGuests'
        ));
    }

    public function create()
    {
        return view('admin.guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'guest_side' => ['required', 'in:groom,bride'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'table_number' => ['nullable', 'string', 'max:50'],
            'rsvp_status' => ['required', 'in:pending,confirmed,declined'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['invitation_code'] = $this->generateInvitationCode();

        Guest::create($validated);

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Guest created successfully.');
    }

    public function show(Guest $guest)
    {
        return view('admin.guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('admin.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'guest_side' => ['required', 'in:groom,bride'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'table_number' => ['nullable', 'string', 'max:50'],
            'rsvp_status' => ['required', 'in:pending,confirmed,declined'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $guest->update($validated);

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Guest updated successfully.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Guest deleted successfully.');
    }


    public function checkIn(Guest $guest)
    {
        if ($guest->checked_in_at) {
            return redirect()
                ->route('admin.guests.show', $guest)
                ->with('success', 'This guest has already checked in.');
        }

        if ($guest->rsvp_status !== 'confirmed') {
            return redirect()
                ->route('admin.guests.show', $guest)
                ->with('error', 'Only confirmed guests can check in.');
        }

        $guest->update([
            'checked_in_at' => now(),
        ]);

        return redirect()
            ->route('admin.guests.show', $guest)
            ->with('success', 'Guest checked in successfully!');
    }

    private function generateInvitationCode(): string
    {
        do {
            $code = 'WED-' . Str::upper(Str::random(8));
        } while (Guest::where('invitation_code', $code)->exists());

        return $code;
    }
}
