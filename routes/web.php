<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\EquipmentController;
use App\Http\Controllers\Web\BookingController as WebBookingController;

/*
|--------------------------------------------------------------------------
| ADMIN WEB CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Web\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Web\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Web\Admin\BookingReportController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/equipments', [EquipmentController::class, 'index'])
    ->name('equipments.index');

Route::get('/equipments/{slug}', [EquipmentController::class, 'show'])
    ->name('equipments.show');

/*
|--------------------------------------------------------------------------
| USER BOOKING (AUTH USER)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/bookings', [WebBookingController::class, 'index'])
        ->name('user.bookings.index');

    Route::get('/bookings/create/{equipment}', [WebBookingController::class, 'create'])
        ->name('user.bookings.create');

    Route::post('/bookings', [WebBookingController::class, 'store'])
        ->name('user.bookings.store');

});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->as('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Master Data
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('equipments', AdminEquipmentController::class);

        // Booking Management
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');

        Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])
            ->name('bookings.approve');

        Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])
            ->name('bookings.reject');

        // ✅ REPORTS (INI YANG KAMU MAU)
        Route::get('/reports/bookings', [BookingReportController::class, 'index'])
            ->name('reports.bookings');
    });

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect('/');
})->middleware('auth')->name('dashboard');

require __DIR__ . '/auth.php';
