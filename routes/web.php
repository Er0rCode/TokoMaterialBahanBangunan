<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; // ← JANGAN LUPA IMPORT

Route::get('/', function () {
    return view('layouts.app');
}); // ← TUTUP YANG INI

Route::resource('users', UserController::class);
Route::get('/kasir', function () {
    return view('kasir.index');
})->name('kasir.index');