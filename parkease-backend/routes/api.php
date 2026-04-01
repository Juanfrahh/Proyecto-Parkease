<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ParkingController;
use App\Http\Controllers\API\ReservationController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\AdminController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/parkings', [ParkingController::class, 'index']);
Route::get('/parkings/{id}', [ParkingController::class, 'show']);
Route::get('/parkings/{id}/spots', [ParkingController::class, 'spots']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/toggle-premium', [AuthController::class, 'togglePremium']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/profile/password', [AuthController::class, 'updatePassword']);
    Route::delete('/profile', [AuthController::class, 'deleteAccount']);
    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']);
    Route::patch('/spots/{id}', [ParkingController::class, 'updateSpot']);
    Route::post('/payment/intent', [PaymentController::class, 'createPaymentIntent']);
    Route::post('/payment/confirm-premium', [PaymentController::class, 'confirmPremium']);
    Route::post('/payment/cancel-premium', [PaymentController::class, 'cancelPremium']);
});

// Rutas admin
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'stats']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::patch('/users/{user}/toggle-premium', [AdminController::class, 'toggleUserPremium']);
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);
    Route::get('/parkings', [AdminController::class, 'parkings']);
    Route::post('/parkings', [AdminController::class, 'storePark']);
    Route::delete('/parkings/{parking}', [AdminController::class, 'deletePark']);
    Route::get('/reservations', [AdminController::class, 'reservations']);
    Route::delete('/reservations/{reservation}', [AdminController::class, 'deleteReservation']);
});