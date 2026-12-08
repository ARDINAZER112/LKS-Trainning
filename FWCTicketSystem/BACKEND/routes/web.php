<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/login', [AdminController::class, 'login']);
Route::get('/sso/{user}', [AdminController::class, 'sso'])
    ->middleware('signed:relative')->name('admin.sso');
Route::match(['get', 'post'], '/logout', [AdminController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/fixtures', [AdminController::class, 'fixtures']);
    Route::get('/stadiums', [AdminController::class, 'stadiums']);
    Route::get('/teams', [AdminController::class, 'teams']);
});
