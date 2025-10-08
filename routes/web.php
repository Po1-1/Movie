<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

// Route untuk halaman utama (menampilkan semua film)
Route::get('/', [MovieController::class, 'index'])->name('movies.index');

// Route untuk halaman "About Us"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Route untuk halaman "Contact"
Route::get('/contact', function () {
    return view('contact');
})->name('contact');