<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', function () {
    return view('login.index');
});

// Halaman Login
Route::get('/login', function () {
    return view('login.index');
})->name('login');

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

// Memproses perubahan password
Route::post('/ubah-password',
    [LupaPasswordController::class, 'updatePassword']
)->name('password.update');

//Login
Route::view('/', 'login.index')->name('login'); // resources/views/login.blade.php

Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.attempt');

Route::view('/peta', 'peta')->middleware('auth')->name('peta');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

//register
Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('register.store');

//admin
Route::view('/admin', 'admin')
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->name('admin.dashboard');

//tambah admin
Route::post('/admin/users', [\App\Http\Controllers\AdminController::class, 'store'])
    ->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->name('admin.users.store');

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('profile.index');

Route::put('/profile', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');