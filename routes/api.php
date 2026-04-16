<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; // Tambahkan baris ini agar $request terbaca

// Route yang bisa diakses tanpa login (Public)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang butuh token (Protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', function (Request $request) {
        return $request->user();
    });
});
Route::get('/admin-data', function() {
    return response()->json(['message' => 'Halo Admin!']);
})->middleware(['auth:sanctum', 'role']);