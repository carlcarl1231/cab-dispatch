<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\RideController as CustomerRideController;
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Http\Controllers\Driver\RideController as DriverRideController;
use App\Http\Controllers\Driver\StatusController;
use App\Http\Controllers\Driver\LocationController;
use App\Http\Controllers\Driver\EarningsController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RideController as AdminRideController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\CancellationController;
use App\Http\Controllers\Api\FareController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // ==================== CUSTOMER ROUTES ====================
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('/book', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book', [BookingController::class, 'store'])->name('book.store');
    Route::get('/rides', [CustomerRideController::class, 'index'])->name('customer.rides');
    Route::get('/rides/{ride}', [CustomerRideController::class, 'show'])->name('rides.show');
    Route::post('/rides/{ride}/cancel', [CustomerRideController::class, 'cancel'])->name('rides.cancel');
    Route::post('/ride/{ride}/rate', [App\Http\Controllers\RatingController::class, 'store'])->name('rating.store');
    // ==================== DRIVER ROUTES ====================
    Route::prefix('driver')->name('driver.')->group(function () {
        Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
        Route::put('/status', [StatusController::class, 'update'])->name('status.update');
        Route::get('/rides', [DriverRideController::class, 'index'])->name('rides');
        Route::post('/rides/{ride}/accept', [DriverRideController::class, 'accept'])->name('rides.accept');
        Route::post('/rides/{ride}/start', [DriverRideController::class, 'start'])->name('rides.start');
        Route::post('/rides/{ride}/complete', [DriverRideController::class, 'complete'])->name('rides.complete');
        Route::get('/earnings', [EarningsController::class, 'index'])->name('earnings');
        Route::post('/location', [LocationController::class, 'update'])->name('location.update');
    });

    // ==================== ADMIN ROUTES ====================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/rides', [AdminRideController::class, 'index'])->name('rides');
        Route::get('/drivers', [AdminDriverController::class, 'index'])->name('drivers');
        Route::get('/drivers/create', [AdminDriverController::class, 'create'])->name('drivers.create');
        Route::post('/drivers', [AdminDriverController::class, 'store'])->name('drivers.store');
        Route::get('/drivers/{driver}/edit', [AdminDriverController::class, 'edit'])->name('drivers.edit');
        Route::put('/drivers/{driver}', [AdminDriverController::class, 'update'])->name('drivers.update');
        Route::delete('/drivers/{driver}', [AdminDriverController::class, 'destroy'])->name('drivers.destroy');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        // Promo management
        Route::get('/promo', [PromoController::class, 'index'])->name('promo');
        Route::get('/promo/create', [PromoController::class, 'create'])->name('promo.create');
        Route::post('/promo', [PromoController::class, 'store'])->name('promo.store');
        Route::get('/promo/{promo}/edit', [PromoController::class, 'edit'])->name('promo.edit');
        Route::put('/promo/{promo}', [PromoController::class, 'update'])->name('promo.update');
        Route::delete('/promo/{promo}', [PromoController::class, 'destroy'])->name('promo.destroy');
        // JSON endpoint for driver modal
        Route::get('/drivers/{driver}/edit-json', [AdminDriverController::class, 'editJson'])->name('drivers.edit-json');
    });

    // ==================== SHARED / API ROUTES ====================
    Route::post('/promo/apply', [PromoCodeController::class, 'apply'])->name('promo.apply');
    Route::post('/ride/{ride}/cancel', [CancellationController::class, 'cancel'])->name('ride.cancel');
    Route::post('/estimate-fare', [FareController::class, 'estimate'])->name('fare.estimate');
});

require __DIR__.'/auth.php';