<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckInController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $guests = Guest::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('invitation_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'confirmed' => Guest::where('rsvp_status', 'confirmed')->count(),
            'checked_in' => Guest::where('rsvp_status', 'confirmed')
                ->whereNotNull('checked_in_at')->count(),
            'not_checked_in' => Guest::where('rsvp_status', 'confirmed')
                ->whereNull('checked_in_at')->count(),
            'checked_in_people' => (int) Guest::where('rsvp_status', 'confirmed')
                ->whereNotNull('checked_in_at')->sum('guest_count'),
        ];

        $history = Guest::whereNotNull('checked_in_at')
            ->latest('checked_in_at')
            ->limit(8)
            ->get();

        return view('admin.check-in.index', compact(
            'guests', 'search', 'stats', 'history'
        ));
    }

    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'payload' => ['required', 'string', 'max:2048'],
        ]);

        $payload = trim($validated['payload']);
        $guest = null;

        // Support old admin guest URLs and new public invitation URLs.
        if (filter_var($payload, FILTER_VALIDATE_URL)) {
            $path = parse_url($payload, PHP_URL_PATH) ?: '';

            // Old QR format: /admin/guests/{id}
            if (preg_match('~(?:^|/)admin/guests/(\d+)(?:/|$)~', $path, $matches)) {
                $guest = Guest::find($matches[1]);
            }

            // New QR format: /invitation/{invitation_code}
            if (!$guest && preg_match('~(?:^|/)invitation/([A-Za-z0-9-]+)(?:/|$)~', $path, $matches)) {
                $payload = strtoupper($matches[1]);
            }
        }

        // Support QR codes containing invitation codes directly.
        if (!$guest) {
            $guest = Guest::where(
                'invitation_code',
                strtoupper($payload)
            )->first();
        }

        if (!$guest) {
            return response()->json([
                'message' => 'No guest was found for this QR code or invitation code.',
            ], 404);
        }

        return response()->json([
            'guest' => $this->guestPayload($guest),
        ]);
    }

    public function store(Request $request, Guest $guest)
    {
        $result = DB::transaction(function () use ($guest) {
            $lockedGuest = Guest::whereKey($guest->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedGuest->checked_in_at) {
                return ['status' => 'already_checked_in', 'guest' => $lockedGuest];
            }

            if ($lockedGuest->rsvp_status !== 'confirmed') {
                return ['status' => 'not_confirmed', 'guest' => $lockedGuest];
            }

            $lockedGuest->forceFill([
                'checked_in_at' => now(),
            ])->save();

            return [
                'status' => 'checked_in',
                'guest' => $lockedGuest->fresh(),
            ];
        });

        $messages = [
            'checked_in' => 'Guest checked in successfully.',
            'already_checked_in' => 'This guest has already checked in.',
            'not_confirmed' => 'Only confirmed guests can check in.',
        ];

        $statusCode = $result['status'] === 'not_confirmed' ? 422 : 200;

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $result['status'],
                'message' => $messages[$result['status']],
                'guest' => $this->guestPayload($result['guest']),
            ], $statusCode);
        }

        return redirect()
            ->route('admin.check-in.index')
            ->with(
                $result['status'] === 'not_confirmed' ? 'error' : 'success',
                $messages[$result['status']]
            );
    }

    private function guestPayload(Guest $guest): array
    {
        return [
            'id' => $guest->id,
            'full_name' => $guest->full_name,
            'phone' => $guest->phone,
            'guest_side' => $guest->guest_side,
            'guest_count' => $guest->guest_count,
            'table_number' => $guest->table_number,
            'invitation_code' => $guest->invitation_code,
            'rsvp_status' => $guest->rsvp_status,
            'checked_in_at' => $guest->checked_in_at?->toIso8601String(),
        ];
    }
}
