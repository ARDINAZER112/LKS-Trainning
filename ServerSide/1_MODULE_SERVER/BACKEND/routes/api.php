<?php

use App\Http\Controllers\AnalyticalEndController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProvidersController;
use App\Http\Controllers\SummaryController;
use Illuminate\Support\Facades\Route;

//Auth
Route::post('/login', [AuthController::class, 'login']);

//Providers Management
Route::get('/providers', [ProvidersController::class,'index']);
Route::post('/providers', [ProvidersController::class,'store']);


//Analytical Endpoint
Route::get('/providers/scores', [AnalyticalEndController::class,'score']);
Route::get('/providers/ranking', [AnalyticalEndController::class,'ranking']);
Route::get('/providers/problematic', [AnalyticalEndController::class,'issue']);

//summary
Route::get('/summary', [SummaryController::class, 'index']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    //Analytical Endpoint
    Route::put('/providers/{provider}', [ProvidersController::class,'update']);
    Route::delete('/providers/{provider}', [ProvidersController::class,'destroy']);
});
