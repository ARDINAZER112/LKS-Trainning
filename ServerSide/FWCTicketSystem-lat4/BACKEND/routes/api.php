<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FixtureController;
use App\Http\Controllers\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Sanctum;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/fixtures', [FixtureController::class, 'index']);
Route::get('/fixtures/{id}', [FixtureController::class, 'show']);
Route::post('/webhook/payment/paid', [WebhookController::class, 'paid']);

Route::middleware(['auth/sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);
    Route::get('/bookings', [BookingController::class,'index']);
    Route::post('/bookings', [BookingController::class,'store']);
    Route::get('/bookings/{id}', [BookingController::class,'show']);

});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
