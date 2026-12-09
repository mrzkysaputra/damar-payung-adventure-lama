<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// Milik Anggota 1 (Aaspina): beranda, dashboard admin, CRUD akun admin, keamanan login.
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/notifikasi/{alert}/baca', [DashboardController::class, 'readAlert'])->name('alerts.read');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'readAll'])->name('alerts.readAll');

    Route::get('/keamanan-login', [SecurityController::class, 'index'])->name('security.index');

    Route::resource('accounts', AccountController::class)->except('show');
});
