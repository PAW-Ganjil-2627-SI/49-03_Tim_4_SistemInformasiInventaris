<?php

use App\Auth\AuthController;
use App\Barang\BarangController;
use App\Kendaraan\KendaraanController;
use App\Rak\RakController;
use App\Vendor\VendorController;
use Illuminate\Support\Facades\Route;

Route::middleware('cek.guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('cek.login')->group(function () {
    Route::get('/', [VendorController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Modul B: Vendor & Supplier
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::middleware('cek.admin')->group(function () {
        Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
        Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
        Route::get('/vendors/{vendor}/edit', [VendorController::class, 'edit'])->name('vendors.edit');
        Route::put('/vendors/{vendor}', [VendorController::class, 'update'])->name('vendors.update');
        Route::patch('/vendors/{vendor}', [VendorController::class, 'update']);
        Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    });
    Route::get('/B_ModulVendorDanSupplier.php', function () {
        return redirect()->route('vendors.index');
    });

    // Modul A: Katalog Barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::patch('/barang/{barang}', [BarangController::class, 'update']);
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');
    });

    // Modul C: Zona & Rak Gudang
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

    // Modul D: Armada Operasional
    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/kendaraan/tambah', [KendaraanController::class, 'create'])->name('kendaraan.create');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::get('/kendaraan/edit/{id}', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');
    });
});
Route::get('/api/barang', function () {     return \App\Barang\Barang::all(); });