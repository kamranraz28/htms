<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GuestController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PosOrderController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\RoomController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    // Public API routes
    Route::prefix('v1')->name('v1.')->group(function () {
        Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
        Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
        Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword'])->name('auth.forgot-password');
        Route::post('auth/reset-password', [AuthController::class, 'resetPassword'])->name('auth.reset-password');

        // Room availability (public for booking engine)
        Route::get('rooms/available', [RoomController::class, 'available'])->name('rooms.available');
        Route::get('room-types', [ReservationController::class, 'roomTypes'])->name('room-types');
        Route::get('rate-plans', [ReservationController::class, 'ratePlans'])->name('rate-plans');
        Route::post('reservations/calculate-price', [ReservationController::class, 'calculatePrice'])->name('reservations.calculate-price');

        // Protected API routes
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
            Route::get('auth/me', [AuthController::class, 'me'])->name('auth.me');

            Route::apiResource('properties', PropertyController::class);
            Route::apiResource('rooms', RoomController::class)->except(['available']);
            Route::apiResource('guests', GuestController::class);
            Route::apiResource('reservations', ReservationController::class);
            Route::get('reservations/{reservation}/details', [ReservationController::class, 'details'])->name('reservations.details');
            Route::post('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])->name('reservations.cancel');

            // Booking Engine
            Route::post('booking/check-availability', [ReservationController::class, 'checkAvailability'])->name('booking.check-availability');
            Route::post('booking/create', [ReservationController::class, 'createBooking'])->name('booking.create');
            Route::post('booking/confirm', [ReservationController::class, 'confirmBooking'])->name('booking.confirm');

            Route::get('menu/outlets', [MenuController::class, 'outlets'])->name('menu.outlets');
            Route::get('menu/{outlet}/items', [MenuController::class, 'items'])->name('menu.items');
            Route::apiResource('pos-orders', PosOrderController::class);
            Route::post('pos-orders/{posOrder}/payment', [PosOrderController::class, 'payment'])->name('pos-orders.payment');

            Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');

            Route::post('payments/process', [PaymentController::class, 'process'])->name('payments.process');
            Route::post('payments/verify', [PaymentController::class, 'verify'])->name('payments.verify');
        });
    });
});
