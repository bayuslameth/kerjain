<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ReviewController;

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    Route::apiResource('services',  ServiceController::class);
    Route::apiResource('bookings',  BookingController::class);
    Route::apiResource('reviews',   ReviewController::class);

    Route::get('/messages/{booking}',  [MessageController::class, 'index']);
    Route::post('/messages',           [MessageController::class, 'store']);
});