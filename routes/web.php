<?php

use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RakController;

Route::get('/', [VendorController::class, 'index'])->name('home');
Route::resource('vendors', VendorController::class);

// Backwards compatibility for old native PHP link
Route::get('/B_ModulVendorDanSupplier.php', function () {
    return redirect()->route('vendors.index');
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/rak', [RakController::class, 'index'])->name('rak.index');

    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/rak/tambah', [RakController::class, 'create'])->name('rak.create');
        Route::post('/rak', [RakController::class, 'store'])->name('rak.store');
        Route::get('/rak/{kode}/edit', [RakController::class, 'edit'])->name('rak.edit');
        Route::put('/rak/{kode}', [RakController::class, 'update'])->name('rak.update');
    });

    Route::delete('/rak/{kode}', [RakController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('rak.destroy');
});