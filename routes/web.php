<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\EnableCors;

Route::middleware(["enable.cors",'throttle:60,1'])->group(function () {
/* Route::post('/register', [AuthController::class, 'handleRegister']);
Route::post('/login', [AuthController::class, 'handleSignIn']);
Route::post('/admin/login', [AuthController::class, 'handleSignIn']);
 */
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'handleLogout']);
    Route::apiResource('/produk', ProductController::class);
    Route::apiResource('/transaksi', TransaksiController::class);

    Route::middleware('isAdmin')->group(function () {
        Route::apiResource('/pelanggan', PelangganController::class);
    });
});

});
