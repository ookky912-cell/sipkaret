<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Khusus Mobile / External Client)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Public Data Endpoints (Hanya informasi publik non-pribadi)
Route::get('/harga-data', [DataController::class, 'getHarga']);
Route::get('/cuaca-data', [DataController::class, 'getCuaca']);

// Protected Farmer Endpoints (Wajib Autentikasi Sanctum, anti-IDOR)
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/sadapan-data', [DataController::class, 'getSadapan']);
    Route::post('/sadapan-data', [DataController::class, 'simpanSadapan']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Protected Admin Stats Endpoint (Wajib Autentikasi + Role Admin)
Route::middleware(['auth:sanctum', 'role:admin'])->group(function (): void {
    Route::get('/stats-data', [DataController::class, 'getAdminStats']);
});
