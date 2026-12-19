<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\FixtureController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/fixtures', [FixtureController::class, 'index']);
Route::get('/fixtures/{fixtureId}', [FixtureController::class, 'show']);

// Dipanggil payment gateway simulator (tanpa Bearer token, sama seperti Postman collection)
Route::post('/webhook/payment/paid', [WebhookController::class, 'paid']);

// Protected (Bearer token / Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{bookingId}', [BookingController::class, 'show']);
});
