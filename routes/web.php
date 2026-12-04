<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
});

// url terpisah
Route::get('/login', function () {
    return view('login.index');
})->name('login');

// lupa password
Route::view('/lupa-sandi', 'lupapassword.index')
    ->name('password.forgot');
