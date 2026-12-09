<?php

use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

// Milik Anggota 4 (Rizky): CRUD Transaksi. Dimuat otomatis oleh routes/web.php (daftar modul 'tiket').
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/transactions/rekap', [TransactionController::class, 'recap'])->name('transactions.recap');
    Route::resource('transactions', TransactionController::class)->except('show');
});
