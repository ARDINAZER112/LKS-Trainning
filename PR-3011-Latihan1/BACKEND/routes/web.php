<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArtistController;

Route::redirect('/', '/login');

Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/concerts', [AdminController::class, 'concert']);
    Route::get('/venues', [AdminController::class, 'venues']);

    Route::resource('artists', ArtistController::class)->except(['show']);
    });
