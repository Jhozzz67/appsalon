<?php

use App\Http\Controllers\AgifyController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CitaApiController;
use App\Http\Controllers\Api\ServicioApiController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

// ---------- Públicas ----------
Route::middleware('throttle:10,1')->prefix('auth')->group(function () {
    Route::post('register', [AuthApiController::class, 'register']);
    Route::post('login', [AuthApiController::class, 'login']);
});

Route::get('servicios', [ServicioApiController::class, 'index']);
Route::get('servicios/{id}', [ServicioApiController::class, 'show'])->whereNumber('id');

// ---------- Con token (cualquier usuario) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('profile', [AuthApiController::class, 'profile']);
        Route::put('profile', [AuthApiController::class, 'updateProfile']);
        Route::post('logout', [AuthApiController::class, 'logout']);
        Route::post('logout-all', [AuthApiController::class, 'logoutAll']);
    });

    Route::get('tokens', [TokenController::class, 'index']);
    Route::delete('tokens/{id}', [TokenController::class, 'destroy'])->whereNumber('id');

    // Citas: el cliente ve y cancela solo las suyas; el admin ve todas
    Route::get('citas', [CitaApiController::class, 'index']);
    Route::get('citas/{id}', [CitaApiController::class, 'show'])->whereNumber('id');
    Route::post('citas', [CitaApiController::class, 'store']);
    Route::delete('citas/{id}', [CitaApiController::class, 'destroy'])->whereNumber('id');

    Route::post('agify/predict', [AgifyController::class, 'apiPredict']);
});

// ---------- Con token + rol admin ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('servicios', [ServicioApiController::class, 'store']);
    Route::put('servicios/{id}', [ServicioApiController::class, 'update'])->whereNumber('id');
    Route::delete('servicios/{id}', [ServicioApiController::class, 'destroy'])->whereNumber('id');
});