<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/books/{books.slug}', [BookController::class,'show'])->name('books.show');
Route::get('/', function () {
    return view('welcome');
});
