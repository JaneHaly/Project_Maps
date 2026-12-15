<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FloorPlanController;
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

// url terpisah
Route::get('/login', function () {
    return view('login.index');
})->name('login');

Route::post('/routing/walking', [RoutingController::class, 'getWalkingRoute'])
    ->name('routing.walking');
