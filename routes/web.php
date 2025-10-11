<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Route untuk Halaman Home
Route::get('/', function () {return view('home');})->name('home');
// movie
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
// user
Route::get('/users', [UserController::class, 'index'])->name('users.index');
// about dan contact
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');