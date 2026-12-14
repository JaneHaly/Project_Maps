<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TwoFactorMiddleware;
use Illuminate\Support\Facades\Route;

// Halaman utama + login (resources/views/login/index.blade.php)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'peta');
    }

    return view('login.index');
})->name('login');

// Login, register, logout
Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('login.attempt');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest', 'throttle:5,1'])
    ->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Lupa password
Route::get('/lupa-sandi', [LupaPasswordController::class, 'index'])
    ->name('password.forgot');
Route::post('/lupa-sandi/kirim-kode', [LupaPasswordController::class, 'sendOtp'])
    ->middleware('throttle:3,1')
    ->name('password.send-otp');
Route::post('/lupa-sandi/verifikasi-kode', [LupaPasswordController::class, 'verifyOtp'])
    ->middleware('throttle:5,1')
    ->name('password.verify-otp');
Route::get('/ubah-password', [LupaPasswordController::class, 'showResetForm'])
    ->name('password.reset.form');
Route::post('/ubah-password', [LupaPasswordController::class, 'updatePassword'])
    ->name('password.update');

// Pengguna yang sudah login
Route::view('/peta', 'peta')->middleware('auth')->name('peta');

// Khusus admin
// Verifikasi Google Authenticator
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/2fa', [TwoFactorController::class, 'show'])->name('2fa.show');
    Route::post('/2fa', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('2fa.verify');
});

Route::middleware(['auth', AdminMiddleware::class, TwoFactorMiddleware::class])->group(function () {
    Route::view('/admin', 'admin.gedung.index')->name('admin.dashboard');

    Route::view('/admin/tambah-admin', 'admin.tambah-admin.index')
        ->name('tambah-admin.index');


    Route::post('/admin/users', [AdminController::class, 'store'])
        ->name('admin.users.store');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});