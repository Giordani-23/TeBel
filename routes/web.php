<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');

// Sementara closure — diganti controller + view asli di Fase 3 (Riwayat).
Route::get('/riwayat', fn () => 'Halaman riwayat (segera)')->name('riwayat');

/*
 * Auth — user yang sudah login tidak boleh buka /masuk dan /daftar
 * (middleware 'guest' mengarahkan ke home).
 */
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.login')->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::view('/daftar', 'auth.register')->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
 * Alur sesi — wajib login. View-nya masih skeleton, logika diisi Fase 4+.
 * Route bernama login harus ada agar redirect otomatis middleware 'auth' jalan.
 */
Route::middleware('auth')->group(function () {
    Route::view('/sesi/aturan', 'study.rules')->name('sesi.aturan');
    Route::view('/sesi/mulai', 'study.session')->name('sesi.mulai');
});
