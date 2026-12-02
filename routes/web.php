<?php

use App\Http\Controllers\Admin\BookingAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [BookingAdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [BookingAdminController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [BookingAdminController::class, 'logout'])->name('logout');

        // Antrean booking
        Route::get('/bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}/approve', [BookingAdminController::class, 'approve'])->name('bookings.approve');
        Route::patch('/bookings/{booking}/reject', [BookingAdminController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/check-in', [BookingAdminController::class, 'checkIn'])->name('bookings.checkin');
        Route::patch('/bookings/{booking}/complete', [BookingAdminController::class, 'complete'])->name('bookings.complete');

        // Task 5.3: Booking manual (walk-in)
        Route::get('/bookings/manual', [BookingAdminController::class, 'createManual'])->name('bookings.manual.create');
        Route::post('/bookings/manual', [BookingAdminController::class, 'storeManual'])->name('bookings.manual.store');

        // Task 5.3: Layanan & kuota (kapasitas kandang & slot jam)
        Route::get('/services-quotas', [BookingAdminController::class, 'servicesAndQuotas'])->name('services.quotas');
        Route::post('/services', [BookingAdminController::class, 'storeService'])->name('services.store');
        Route::put('/services/{service}', [BookingAdminController::class, 'updateService'])->name('services.update');
        Route::post('/slots', [BookingAdminController::class, 'storeOrUpdateSlot'])->name('slots.upsert');
    });
});