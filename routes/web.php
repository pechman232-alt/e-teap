
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\CheckInController;
use App\Http\Controllers\Admin\WeddingEventController;
use App\Http\Controllers\Admin\WeddingSettingController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\WeddingHomeController;
use App\Http\Controllers\PublicRsvpController;
use App\Http\Controllers\PublicInvitationController;

// Public Wedding Website
Route::get('/', [WeddingHomeController::class, 'index'])
    ->name('wedding.home');

// Public Wedding RSVP
Route::post('/rsvp', [PublicRsvpController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('wedding.rsvp');

// Public Guest Invitation
Route::get('/invitation/{code}', [PublicInvitationController::class, 'show'])
    ->name('invitation.show');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest Authentication
    Route::middleware('guest')->group(function () {

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');
    });

    // Authenticated Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Wedding Check-in Dashboard
        Route::get('/check-in', [CheckInController::class, 'index'])
            ->name('check-in.index');

        Route::post('/check-in/lookup', [CheckInController::class, 'lookup'])
            ->name('check-in.lookup');

        Route::post('/check-in/{guest}', [CheckInController::class, 'store'])
            ->name('check-in.store');

        // Guest Management
        Route::resource('guests', GuestController::class);

        Route::post('/guests/{guest}/check-in', [GuestController::class, 'checkIn'])
            ->name('guests.check-in');

        // Wedding Events Management
        Route::resource('events', WeddingEventController::class);

        // Wedding Settings Management
        Route::get('/settings', [WeddingSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [WeddingSettingController::class, 'update'])
            ->name('settings.update');

        // Couple Gallery Management
        Route::resource('photos', PhotoController::class)
            ->except(['show']);

        // Toggle Featured Photo
        Route::patch('/photos/{photo}/featured', [PhotoController::class, 'toggleFeatured'])
            ->name('photos.featured');

        // Set Cover Photo
        Route::patch('/photos/{photo}/cover', [PhotoController::class, 'setCover'])
            ->name('photos.cover');

        // Admin Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        // Add this route OUTSIDE the admin/auth middleware groups:
Route::get('/invitation/{code}', [WeddingHomeController::class, 'invitation'])
    ->where('code', '[A-Za-z0-9-]+')
    ->name('wedding.invitation');
            
    });

});
