<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LupaPasswordController;

// Halaman utama
Route::get('/', function () {
    return view('login.index');
});

// Halaman Login
Route::get('/login', function () {
    return view('login.index');
})->name('login');


// =====================================
// LUPA PASSWORD
// =====================================

// Menampilkan halaman Lupa Password
Route::get('/lupa-sandi',
    [LupaPasswordController::class, 'index']
)->name('password.forgot');

// Mengirim kode OTP melalui email
Route::post('/lupa-sandi/kirim-kode',
    [LupaPasswordController::class, 'sendOtp']
)->name('password.send-otp');

// Memverifikasi kode OTP
Route::post('/lupa-sandi/verifikasi-kode',
    [LupaPasswordController::class, 'verifyOtp']
)->name('password.verify-otp');

// Menampilkan halaman Ubah Password setelah OTP terverifikasi
Route::get('/ubah-password',
    [LupaPasswordController::class, 'showResetForm']
)->name('password.reset.form');
