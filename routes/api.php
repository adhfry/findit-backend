<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ItemController;
use Illuminate\Support\Facades\Route;

// Rute Publik (Semua orang bisa melihat dan mencari)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/items', [ItemController::class, 'index']); // Mengambil semua barang / pencarian realtime

// Rute Terlindungi (Harus Login Dulu) 🔒
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

                                                                               // Rute Laporan Barang
    Route::post('/items', [ItemController::class, 'store']);                   // Buat laporan
    Route::put('/items/{id}/status', [ItemController::class, 'updateStatus']); // Tandai sudah ketemu
    Route::delete('/items/{id}', [ItemController::class, 'destroy']);          // Khusus Admin
});
