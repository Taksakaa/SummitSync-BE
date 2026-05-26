<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\QuotaController;
use App\Http\Controllers\Api\AuthController;

// ─── AUTH (public) ─────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// ─── AUTH (protected) ──────────────────────────────────────────
Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
});

// ─── BOOKINGS (protected) ──────────────────────────────────────
Route::middleware('auth:sanctum')->prefix('bookings')->group(function () {
    Route::get('/',           [BookingController::class, 'index']);
    Route::get('/{id}',       [BookingController::class, 'show']);
    Route::post('/',          [BookingController::class, 'store']);
    Route::patch('/{id}/pay', [BookingController::class, 'pay']);
    Route::delete('/{id}',    [BookingController::class, 'destroy']);
});

// ─── QUOTAS (public) ───────────────────────────────────────────
Route::prefix('quotas')->group(function () {
    Route::get('/',          [QuotaController::class, 'index']);
    Route::get('/{routeId}', [QuotaController::class, 'show']);
});

Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
    Route::get('/stats',   [AuthController::class, 'stats']); // ← tambah ini
});