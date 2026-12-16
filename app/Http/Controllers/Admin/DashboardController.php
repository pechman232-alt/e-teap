<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Photo;
use App\Models\WeddingEvent;

class DashboardController extends Controller
{
    public function index()
    {
        // Guest statistics: people count
        $totalGuests = Guest::sum('guest_count');

        $confirmedGuests = Guest::where('rsvp_status', 'confirmed')
            ->sum('guest_count');

        $pendingGuests = Guest::where('rsvp_status', 'pending')
            ->sum('guest_count');

        $declinedGuests = Guest::where('rsvp_status', 'declined')
            ->sum('guest_count');

        $checkedInGuests = Guest::whereNotNull('checked_in_at')
            ->sum('guest_count');

        // Check-in progress percentage
        $checkInRate = $confirmedGuests > 0
            ? round(($checkedInGuests / $confirmedGuests) * 100, 1)
            : 0;

        // Guest records count
        $totalGuestRecords = Guest::count();

        $pendingGuestRecords = Guest::where('rsvp_status', 'pending')->count();

        $declinedGuestRecords = Guest::where('rsvp_status', 'declined')->count();

        // Confirmed people by guest side
        $groomConfirmedPeople = Guest::where('guest_side', 'groom')
            ->where('rsvp_status', 'confirmed')
            ->sum('guest_count');

        $brideConfirmedPeople = Guest::where('guest_side', 'bride')
            ->where('rsvp_status', 'confirmed')
            ->sum('guest_count');

        $groomGuestRecords = Guest::where('guest_side', 'groom')->count();

        $brideGuestRecords = Guest::where('guest_side', 'bride')->count();

        // Photo statistics
        $totalPhotos = Photo::count();

        $pendingPhotos = Photo::where('status', 'pending')->count();

        $approvedPhotos = Photo::where('status', 'approved')->count();

        // RSVP trend: last 7 days, including today
        $rsvpTrend = collect(range(6, 1))
            ->map(function ($daysAgo) {
                $date = now()->subDays($daysAgo);

                return [
                    'date' => $date->format('Y-m-d'),
                    'label' => $date->format('d M'),
                    'count' => Guest::whereDate('created_at', $date->toDateString())
                        ->count(),
                ];
            })
            ->push([
                'date' => now()->toDateString(),
                'label' => now()->format('d M'),
                'count' => Guest::whereDate('created_at', now()->toDateString())
                    ->count(),
            ]);

        // Guest distribution percentages (confirmed people)
        $confirmedSideTotal = $groomConfirmedPeople + $brideConfirmedPeople;

        $groomDistributionRate = $confirmedSideTotal > 0
            ? round(($groomConfirmedPeople / $confirmedSideTotal) * 100, 1)
            : 0;

        $brideDistributionRate = $confirmedSideTotal > 0
            ? round(($brideConfirmedPeople / $confirmedSideTotal) * 100, 1)
            : 0;

        // Wedding event analytics
        $confirmedGuestRecords = Guest::where('rsvp_status', 'confirmed')->count();

        $rsvpConfirmationRate = $totalGuestRecords > 0
            ? round(($confirmedGuestRecords / $totalGuestRecords) * 100, 1)
            : 0;

        $attendanceRate = $checkInRate;
        $expectedGuests = $confirmedGuests;
        $remainingGuests = max(0, $expectedGuests - $checkedInGuests);

        // Photo upload activity: last 7 days, including today
        $photoUploadTrend = collect(range(6, 1))
            ->map(function ($daysAgo) {
                $date = now()->subDays($daysAgo);

                return [
                    'date' => $date->format('Y-m-d'),
                    'label' => $date->format('d M'),
                    'count' => Photo::whereDate('created_at', $date->toDateString())
                        ->count(),
                ];
            })
            ->push([
                'date' => now()->toDateString(),
                'label' => now()->format('d M'),
                'count' => Photo::whereDate('created_at', now()->toDateString())
                    ->count(),
            ]);

        // Recent guests
        $recentGuests = Guest::latest()
            ->take(5)
            ->get();

        // Upcoming published events
        $upcomingEvents = WeddingEvent::where('is_published', true)
            ->whereNotNull('starts_at')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGuests',
            'confirmedGuests',
            'pendingGuests',
            'declinedGuests',
            'checkedInGuests',
            'checkInRate',
            'totalGuestRecords',
            'pendingGuestRecords',
            'declinedGuestRecords',
            'groomConfirmedPeople',
            'brideConfirmedPeople',
            'groomGuestRecords',
            'brideGuestRecords',
            'rsvpTrend',
            'groomDistributionRate',
            'brideDistributionRate',
            'rsvpConfirmationRate',
            'attendanceRate',
            'expectedGuests',
            'remainingGuests',
            'photoUploadTrend',
            'totalPhotos',
            'pendingPhotos',
            'approvedPhotos',
            'recentGuests',
            'upcomingEvents'
        ));
    }
}
