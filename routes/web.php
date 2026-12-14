<?php

use App\Http\Controllers\IndoorController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\RoutingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MapController::class, 'index'])->name('map');

Route::get('/indoor', [IndoorController::class, 'index'])->name('indoor');

// url terpisah
Route::get('/login', function () {
    return view('login.index');
})->name('login');

Route::post('/routing/walking', [RoutingController::class, 'getWalkingRoute'])
    ->name('routing.walking');
