<?php

use App\Http\Controllers\Admin\CurugController as AdminCurugController;
use App\Http\Controllers\Admin\CurugPhotoController;
use App\Http\Controllers\Admin\CurugQuotaController;
use App\Http\Controllers\Admin\SafetyInfoController;
use App\Http\Controllers\Public\CurugController;
use App\Http\Controllers\Public\SafetyController;
use Illuminate\Support\Facades\Route;

Route::get('/curug', [CurugController::class, 'index'])->name('curug.index');
Route::get('/curug/{curug:slug}', [CurugController::class, 'show'])->name('curug.show');
Route::get('/keselamatan', [SafetyController::class, 'index'])->name('safety.index');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('curugs', AdminCurugController::class)->except('show');

    Route::get('/curugs/{curug}/kuota', [CurugQuotaController::class, 'index'])->name('curugs.quotas.index');
    Route::post('/curugs/{curug}/kuota', [CurugQuotaController::class, 'store'])->name('curugs.quotas.store');
    Route::delete('/kuota/{quota}', [CurugQuotaController::class, 'destroy'])->name('quotas.destroy');

    Route::post('/curugs/{curug}/foto', [CurugPhotoController::class, 'store'])->name('curugs.photos.store');
    Route::delete('/foto-curug/{photo}', [CurugPhotoController::class, 'destroy'])->name('curugs.photos.destroy');

    Route::resource('safety', SafetyInfoController::class)->except('show')->parameters(['safety' => 'safetyInfo']);
});
