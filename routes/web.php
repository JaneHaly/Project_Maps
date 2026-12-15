<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FloorPlanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndoorController;
use App\Http\Controllers\LupaPasswordController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutingController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\TwoFactorMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama CampusMap tetap halaman peta.
Route::get('/', [MapController::class, 'index'])->name('map');

// Alias URL peta dari origin/main; nama route dibedakan agar tidak duplikat.
Route::get('/map', [MapController::class, 'index'])->name('map.page');

Route::get('/indoor', [IndoorController::class, 'index'])->name('indoor');

// Admin Management.
// Middleware dijalankan berurutan: login, role admin, lalu verifikasi 2FA.
Route::middleware([
    'auth',
    AdminMiddleware::class,
    TwoFactorMiddleware::class,
])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'pages.admin.dashboard')->name('dashboard');
    Route::get('/tambah-admin', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/tambah-admin', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/kampus', [CampusController::class, 'index'])->name('campuses.index');
    Route::get('/gedung', [BuildingController::class, 'index'])->name('buildings.index');
    Route::get('/gedung/create', [BuildingController::class, 'create'])->name('buildings.create');
    Route::post('/gedung', [BuildingController::class, 'store'])->name('buildings.store');
    Route::get('/gedung/{building}', [BuildingController::class, 'show'])->name('buildings.show');
    Route::get('/gedung/{building}/edit', [BuildingController::class, 'edit'])->name('buildings.edit');
    Route::put('/gedung/{building}', [BuildingController::class, 'update'])->name('buildings.update');
    Route::delete('/gedung/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');
    Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
    Route::post('/gedung/{building}/fasilitas', [FacilityController::class, 'store'])->name('facilities.store');
    Route::delete('/gedung/{building}/fasilitas/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');
    Route::get('/denah-lantai', [FloorPlanController::class, 'index'])->name('floor-plans.index');
    Route::get('/denah-lantai/create', [FloorPlanController::class, 'create'])->name('floor-plans.create');
    Route::post('/denah-lantai', [FloorPlanController::class, 'store'])->name('floor-plans.store');
    Route::get('/denah-lantai/{floorPlan}', [FloorPlanController::class, 'show'])->name('floor-plans.show');
    Route::get('/denah-lantai/{floorPlan}/edit', [FloorPlanController::class, 'edit'])->name('floor-plans.edit');
    Route::put('/denah-lantai/{floorPlan}', [FloorPlanController::class, 'update'])->name('floor-plans.update');
    Route::delete('/denah-lantai/{floorPlan}', [FloorPlanController::class, 'destroy'])->name('floor-plans.destroy');
});

// Halaman login. Logika redirect dari origin/main dipindahkan dari '/' agar
// halaman utama tetap berupa peta.
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route(
            Auth::user()->role === 'admin'
                ? 'admin.dashboard'
                : 'map'
        );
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

// Alias lama untuk pengguna yang sudah login; arahkan ke halaman Maps.
Route::get('/peta', fn () => redirect()->route('map'))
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
    // origin/main: pembuatan admin langsung dari AdminController.
    // Nama route dibedakan karena admin.users.store sudah dipakai AdminUserController.
    Route::post('/admin/users', [AdminController::class, 'store'])
        ->name('admin.users.store.direct');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});
