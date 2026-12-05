<?php

use App\Http\Controllers\FixtureController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\AuthController;
// use App\Http\Controllers\BookController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

// Route::prefix('v1')->group(function () {
    // Public
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/fixtures', [FixtureController::class, 'index']);
    Route::get('/fixtures/{fixture}', [FixtureController::class, 'show']);

    // Payment Gateway (Simulation)
    Route::post('/webhook/payment/paid', [WebhookController::class,'']);

    // Bearer Token | Sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('bookings', [BookingController::class, 'index']);
        Route::post('bookings', [BookingController::class, 'store']);
        Route::get('bookings/{booking}', [BookingController::class, 'show']);

        // // admin
        // Route::middleware('role:admin')->group(function () {
        //     Route::post('books', [BookController::class, 'store']);
        //     Route::put('books/{slug}', [BookController::class, 'update']);
        //     Route::delete('books/{slug}', [BookController::class, 'destroy']);
        //     Route::post('books/{slug}/restock', [BookController::class, 'restock']);
        //     Route::post('loans/{code}/return', [LoanController::class, 'returnBook']);
        //     Route::get('reports/summary', [LoanController::class, 'summary']);
        // });

        // member
        Route::post('loans', [LoanController::class, 'store'])->middleware('role:member');
    });
// });
