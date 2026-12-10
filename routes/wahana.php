<?php

use App\Http\Controllers\Admin\AttractionController as AdminAttractionController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContactInfoController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackagePhotoController;
use App\Http\Controllers\Public\AttractionController;
use App\Http\Controllers\Public\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/wahana', [AttractionController::class, 'index'])->name('wahana.index');
Route::get('/wahana/{attraction:slug}', [AttractionController::class, 'show'])->name('wahana.show');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('attractions', AdminAttractionController::class)->except('show');

    Route::post('/attractions/{attraction}/paket', [PackageController::class, 'store'])->name('attractions.packages.store');
    Route::put('/paket/{package}', [PackageController::class, 'update'])->name('packages.update');
    Route::delete('/paket/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');

    Route::post('/paket/{package}/foto', [PackagePhotoController::class, 'store'])->name('packages.photos.store');
    Route::delete('/foto-paket/{photo}', [PackagePhotoController::class, 'destroy'])->name('packages.photos.destroy');

    Route::resource('clients', ClientController::class)->except('show');

    Route::get('/kontak', [ContactInfoController::class, 'edit'])->name('contact.edit');
    Route::put('/kontak', [ContactInfoController::class, 'update'])->name('contact.update');
});