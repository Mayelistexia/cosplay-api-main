<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\RoleRequestController;

Route::middleware(['enable.cors', 'throttle:api'])->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'handleRegister']);
        Route::post('/login', [AuthController::class, 'handleSignIn']);
        Route::post('/admin/login', [AuthController::class, 'handleSignIn']);
    });
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'handleLogout']);
    });
});

