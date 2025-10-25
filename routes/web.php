<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// == HALAMAN PUBLIK (TIDAK PERLU LOGIN) ==
// Halaman login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
// Proses login
Route::post('/login', [LoginController::class, 'login'])->name('login.post');


// == HALAMAN PRIVAT (HARUS LOGIN) ==
// Kita gunakan middleware 'auth' untuk memblokir semua route di dalam grup ini
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Manajemen User
    Route::resource('users', UserController::class);

    // Proses Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // (Nanti tambahkan route privat lainnya di sini)
});