<?php

use App\Auth\AuthApiController;
use App\Vendor\VendorApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('cek.api')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/vendors', [VendorApiController::class, 'index'])->name('api.vendors.index');
    Route::get('/vendors/{vendor}', [VendorApiController::class, 'show'])->name('api.vendors.show');

    Route::middleware('cek.admin')->group(function () {
        Route::post('/vendors', [VendorApiController::class, 'store'])->name('api.vendors.store');
        Route::put('/vendors/{vendor}', [VendorApiController::class, 'update'])->name('api.vendors.update');
        Route::patch('/vendors/{vendor}', [VendorApiController::class, 'update']);
        Route::delete('/vendors/{vendor}', [VendorApiController::class, 'destroy'])->name('api.vendors.destroy');
    });
});
