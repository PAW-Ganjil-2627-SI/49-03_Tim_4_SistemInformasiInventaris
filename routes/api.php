<?php

use App\Auth\AuthApiController;
use App\Barang\BarangApiController;
use App\Kendaraan\KendaraanApiController;
use App\Rak\RakApiController;
use App\Vendor\VendorApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('cek.api')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Modul B: Vendor & Supplier
    Route::get('/vendors', [VendorApiController::class, 'index'])->name('api.vendors.index');
    Route::get('/vendors/{vendor}', [VendorApiController::class, 'show'])->name('api.vendors.show');

    Route::middleware('cek.admin')->group(function () {
        Route::post('/vendors', [VendorApiController::class, 'store'])->name('api.vendors.store');
        Route::put('/vendors/{vendor}', [VendorApiController::class, 'update'])->name('api.vendors.update');
        Route::patch('/vendors/{vendor}', [VendorApiController::class, 'update']);
        Route::delete('/vendors/{vendor}', [VendorApiController::class, 'destroy'])->name('api.vendors.destroy');
    });

    // Modul A: Katalog Barang
    Route::get('/barang', [BarangApiController::class, 'index'])->name('api.barang.index');
    Route::get('/barang/{barang}', [BarangApiController::class, 'show'])->name('api.barang.show');

    Route::middleware('role:admin,staff')->group(function () {
        Route::post('/barang', [BarangApiController::class, 'store'])->name('api.barang.store');
        Route::put('/barang/{barang}', [BarangApiController::class, 'update'])->name('api.barang.update');
        Route::patch('/barang/{barang}', [BarangApiController::class, 'update']);
        Route::delete('/barang/{barang}', [BarangApiController::class, 'destroy'])->name('api.barang.destroy');
    });

    // Modul C: Zona & Rak Gudang
    Route::get('/rak', [RakApiController::class, 'index'])->name('api.rak.index');
    Route::get('/rak/{rak}', [RakApiController::class, 'show'])->name('api.rak.show');

    Route::middleware('role:admin,staff')->group(function () {
        Route::post('/rak', [RakApiController::class, 'store'])->name('api.rak.store');
        Route::put('/rak/{rak}', [RakApiController::class, 'update'])->name('api.rak.update');
        Route::patch('/rak/{rak}', [RakApiController::class, 'update']);
    });

    Route::delete('/rak/{rak}', [RakApiController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('api.rak.destroy');

    // Modul D: Armada Operasional
    Route::get('/kendaraan', [KendaraanApiController::class, 'index'])->name('api.kendaraan.index');
    Route::get('/kendaraan/{kendaraan}', [KendaraanApiController::class, 'show'])->name('api.kendaraan.show');

    Route::middleware('role:admin,staff')->group(function () {
        Route::post('/kendaraan', [KendaraanApiController::class, 'store'])->name('api.kendaraan.store');
        Route::put('/kendaraan/{kendaraan}', [KendaraanApiController::class, 'update'])->name('api.kendaraan.update');
        Route::patch('/kendaraan/{kendaraan}', [KendaraanApiController::class, 'update']);
        Route::delete('/kendaraan/{kendaraan}', [KendaraanApiController::class, 'destroy'])->name('api.kendaraan.destroy');
    });
});
