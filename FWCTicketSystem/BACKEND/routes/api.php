<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FixtureController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;

// Publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/fixtures', [FixtureController::class, 'index']);
Route::get('/fixtures/{fixture}', [FixtureController::class, 'show'])->whereNumber('fixture');

// Gateway
Route::post('/webhook/payment/paid', [WebhookController::class, 'paid']);

// Bearer token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/session', [AdminController::class, 'ssoLink']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->whereNumber('booking');
});
