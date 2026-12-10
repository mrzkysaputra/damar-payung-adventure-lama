<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// File ini HANYA dimiliki Anggota 1. Anggota lain tidak mengubahnya.

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::view('/lupa-sandi', 'auth.lupa-sandi')->name('login.help');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Satu file route per pemilik modul.
foreach (['home', 'curug', 'wahana', 'tiket'] as $module) {
     if (file_exists(__DIR__."/{$module}.php")) {
        require __DIR__."/{$module}.php";
     }
}
