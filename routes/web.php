
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\RoutingController;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TwoFactorMiddleware;

// Halaman utama + login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(
            Auth::user()->role === 'admin'
                ? 'admin.dashboard'
                : 'map'
        );
    }

    return view('login.index');
})->name('login');

// Halaman peta dari MapController
Route::get('/map', [MapController::class, 'index'])
    ->name('map');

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
Route::view('/peta', 'peta')
    ->middleware('auth')
    ->name('peta');

// Routing berjalan kaki
Route::post('/routing/walking', [RoutingController::class, 'getWalkingRoute'])
    ->name('routing.walking');

// Verifikasi Google Authenticator
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/2fa', [TwoFactorController::class, 'show'])
        ->name('2fa.show');

    Route::post('/2fa', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('2fa.verify');
});

// Khusus admin
Route::middleware([
    'auth',
    AdminMiddleware::class,
    TwoFactorMiddleware::class
])->group(function () {
    Route::view('/admin', 'admin')
        ->name('admin.dashboard');

    Route::post('/admin/users', [AdminController::class, 'store'])
        ->name('admin.users.store');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});
