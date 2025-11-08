<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\OrderController;

// Endpoint publik (Login/Register)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang butuh login (terproteksi)
Route::middleware('auth:sanctum')->group(function () {
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/user', [AuthController::class, 'user']); // Ambil data user yg login

// Rute untuk mengelola Layanan (khusus admin)
Route::apiResource('/services', ServiceController::class);

// Rute untuk Pesanan
Route::post('/orders', [OrderController::class, 'store']); // Buat pesanan baru
Route::get('/orders', [OrderController::class, 'index']); // Lihat riwayat pesanan
Route::get('/orders/{id}', [OrderController::class, 'show']); // Lihat detail pesanan
Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']); // Update status (misal: 'Selesai')
});
