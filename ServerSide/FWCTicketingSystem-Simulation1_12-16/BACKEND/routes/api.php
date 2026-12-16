<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\FixtureController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/webhook/payment/paid',    [WebhookController::class, 'paid']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route::apiResource('items', ItemController::class);

    Route::get('/fixtures', [FixtureController::class, 'index']);
    Route::get('/fixtures/{id}', [FixtureController::class, 'show']);

    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get ('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
});
