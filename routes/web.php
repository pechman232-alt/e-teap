<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\CheckInController;
use App\Http\Controllers\Admin\WeddingEventController;
use App\Http\Controllers\Admin\WeddingSettingController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\WeddingGiftController;

// Finance Controllers
use App\Http\Controllers\Finance\DashboardController as FinanceDashboardController;
use App\Http\Controllers\Finance\TransactionController;
use App\Http\Controllers\Finance\ReportController;
use App\Http\Controllers\Finance\CategoryController;
use App\Http\Controllers\Finance\ExchangeRateController;

// Public Controllers
use App\Http\Controllers\WeddingHomeController;
use App\Http\Controllers\PublicRsvpController;
use App\Http\Controllers\PublicInvitationController;


/*
|--------------------------------------------------------------------------
| Public Wedding Website
|--------------------------------------------------------------------------
*/

Route::get('/', [WeddingHomeController::class, 'index'])
    ->name('wedding.home');

Route::post('/rsvp', [PublicRsvpController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('wedding.rsvp');

Route::get('/invitation/{code}', [PublicInvitationController::class, 'show'])
    ->where('code', '[A-Za-z0-9-]+')
    ->name('invitation.show');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Authentication
        |--------------------------------------------------------------------------
        */

        Route::middleware('guest')->group(function () {

            Route::get('/login', [AuthController::class, 'showLogin'])
                ->name('login');

            Route::post('/login', [AuthController::class, 'login'])
                ->name('login.submit');

        });


        /*
        |--------------------------------------------------------------------------
        | Authenticated Admin
        |--------------------------------------------------------------------------
        */

        Route::middleware(['auth', 'admin'])->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Admin Dashboard
            |--------------------------------------------------------------------------
            */

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');


            /*
            |--------------------------------------------------------------------------
            | Wedding Management
            |--------------------------------------------------------------------------
            */

            // Check-in
            Route::get('/check-in', [CheckInController::class, 'index'])
                ->name('check-in.index');

            Route::post('/check-in/lookup', [CheckInController::class, 'lookup'])
                ->name('check-in.lookup');

            Route::post('/check-in/{guest}', [CheckInController::class, 'store'])
                ->name('check-in.store');


            // Guests
            Route::resource('guests', GuestController::class);

            Route::post('/guests/{guest}/check-in', [GuestController::class, 'checkIn'])
                ->name('guests.check-in');


            // Events
            Route::resource('events', WeddingEventController::class);


            // Wedding Settings
            Route::get('/settings', [WeddingSettingController::class, 'index'])
                ->name('settings.index');

            Route::put('/settings', [WeddingSettingController::class, 'update'])
                ->name('settings.update');


            // Couple Gallery
            Route::resource('photos', PhotoController::class)
                ->except(['show']);

            Route::patch('/photos/{photo}/featured', [PhotoController::class, 'toggleFeatured'])
                ->name('photos.featured');

            Route::patch('/photos/{photo}/cover', [PhotoController::class, 'setCover'])
                ->name('photos.cover');


            /*
            |--------------------------------------------------------------------------
            | Finance Tracker
            |--------------------------------------------------------------------------
            */

            Route::prefix('finance')
                ->name('finance.')
                ->group(function () {

                    // Finance Dashboard
                    Route::get('/', [FinanceDashboardController::class, 'index'])
                        ->name('dashboard');


                    // Shared Opening Balance Management
                    Route::post('/opening-balance', [
                        FinanceDashboardController::class,
                        'updateOpeningBalance'
                    ])->name('opening-balance.update');


                    // Transaction Management
                    Route::resource('transactions', TransactionController::class)
                        ->except(['show']);


                    // Reports & Analytics
                    Route::get('/reports', [ReportController::class, 'index'])
                        ->name('reports.index');

                    Route::get('/reports/export', [ReportController::class, 'export'])
                        ->name('reports.export');


                    // Category Management
                    Route::get('/categories', [CategoryController::class, 'index'])
                        ->name('categories.index');

                    Route::post('/categories', [CategoryController::class, 'store'])
                        ->name('categories.store');

                    Route::put('/categories/{category}', [CategoryController::class, 'update'])
                        ->name('categories.update');

                    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])
                        ->name('categories.toggle');

                    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
                        ->name('categories.destroy');


                    // Exchange Rate Settings
                    Route::get('/exchange-rates', [ExchangeRateController::class, 'index'])
                        ->name('exchange-rates.index');

                    Route::post('/exchange-rates', [ExchangeRateController::class, 'store'])
                        ->name('exchange-rates.store');

                });


            /*
            |--------------------------------------------------------------------------
            | Wedding Gift Register
            |--------------------------------------------------------------------------
            */

            Route::resource('gifts', WeddingGiftController::class)
                ->except(['show']);


            /*
            |--------------------------------------------------------------------------
            | Admin Logout
            |--------------------------------------------------------------------------
            */

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

        });

    });
