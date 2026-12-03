<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function () {
    Route::post('auth/login', [AuthController::class,'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class,'logout']);

        Route::get('books', [BookController::class,'index']);
        Route::get('books/{slug}', [BookController::class,'show']);
        Route::get('loans', [LoanController::class,'index']);
        Route::get('loans/{code}', [LoanController::class,'show']);

        Route::middleware('role:admin')->group(function () {
            Route::post('books', [BookController::class,'store']);
            Route::put('books/{slug}', [BookController::class,'update']);
            Route::delete('books/{slug}', [BookController::class,'destroy']);
            Route::post('books/{slug}/restock', [BookController::class,'restock']);
            Route::post('loans/{code}/return', [LoanController::class,'returnBook']);
            Route::post('report/summary', [LoanController::class,'summary']);
    });
    Route::post('loans', [LoanController::class,'store'])->middleware('role:member');
    });
});
