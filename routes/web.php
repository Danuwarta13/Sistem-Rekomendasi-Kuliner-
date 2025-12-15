<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\KulinerController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


// Rekomendasi
Route::resource('/', RekomendasiController::class);
Route::get('/rekomendasi-kuliner', [RekomendasiController::class, 'rekomendasi']);

// kuliner
Route::resource('kuliner', KulinerController::class);

// Info
Route::resource('info', InfoController::class);


// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard setelah login
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::resource('admin', AdminController::class)->middleware('auth');
