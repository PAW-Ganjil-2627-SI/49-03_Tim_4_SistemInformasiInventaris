<?php

use App\Auth\AuthController;
use App\Vendor\VendorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RakController;

Route::middleware('cek.guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('cek.login')->group(function () {
    Route::get('/', [VendorController::class, 'index'])->name('home');
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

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