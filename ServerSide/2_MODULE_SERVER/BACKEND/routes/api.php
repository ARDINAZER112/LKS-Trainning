<?php

use App\Http\Controllers\AnalyticalEndController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminOnly;

//Authentication
Route::post('/login', [AuthController::class,'login']);

//Provider Management
Route::get('/providers', [ProviderController::class,'index']);
Route::post('/providers', [ProviderController::class,'store']);
Route::put('/providers/{providers}', [ProviderController::class,'update']);
Route::delete('/providers/{providers}', [ProviderController::class,'destroy']);

//Bearer Token
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post ('/logout', [AuthController::class,'logout']);

    //Analytical Endpoint
    Route::get('/providers/scores', [AnalyticalEndController::class, 'score']);
    Route::get('/providers/ranking', [AnalyticalEndController::class, 'ranking']);
    Route::get('/providers/problematic', [AnalyticalEndController::class, 'problem']);
    Route::get('/summary', [AnalyticalEndController::class, 'summary']);
});

//Admin Validation
Route::middleware(AdminOnly::class)->group(function () {
    Route::apiResource ('providers', ProviderController::class)->whereNumber('provider');
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
