<?php

use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\IndoorController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\RoutingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapController::class, 'index'])->name('map');

Route::get('/indoor', [IndoorController::class, 'index'])->name('indoor');

// Admin Management (kerangka internal).
// Belum memakai middleware role/admin; integrasi menunggu autentikasi admin.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'pages.admin.dashboard')->name('dashboard');
    Route::get('/kampus', [CampusController::class, 'index'])->name('campuses.index');
    Route::view('/gedung', 'pages.admin.buildings')->name('buildings.index');
    Route::view('/fasilitas', 'pages.admin.facilities')->name('facilities.index');
    Route::view('/denah-lantai', 'pages.admin.floor-plans')->name('floor-plans.index');
});

// url terpisah
Route::get('/login', function () {
    return view('login.index');
})->name('login');

Route::post('/routing/walking', [RoutingController::class, 'getWalkingRoute'])
    ->name('routing.walking');
