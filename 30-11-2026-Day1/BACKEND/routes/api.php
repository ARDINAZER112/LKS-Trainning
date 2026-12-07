<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EndpointController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SumaryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route::apiResource('providers', ProviderController::class);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);

    Route::get('/providers/scores', [EndpointController::class,'scores']);
    Route::get('/providers/ranking', [EndpointController::class,'ranking']);
    Route::get('/providers/problematic', [EndpointController::class,'problematic']);
    Route::get('/summary', [SumaryController::class,'index']);
    
Route::middleware('role:admin')->group(function () {
    Route::get('/providers', [ProviderController::class, 'index']);
    Route::post('/providers', [ProviderController::class, 'store']);
    Route::put('/providers/{provider}', [ProviderController::class, 'update']);
    Route::delete('/providers/{provider}', [ProviderController::class, 'destroy']);
});
});
