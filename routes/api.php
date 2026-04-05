<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\AuthController;

// =====================
// PUBLIC ROUTES
// =====================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/ping', fn() => response()->json(['message' => 'pong']));

// =====================
// PROTECTED ROUTES (JWT)
// =====================
Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    //Semua buku harus login
    Route::apiResource('/books', BookController::class);

    //Semua product harus login
    Route::apiResource('/products', ProductController::class);
});