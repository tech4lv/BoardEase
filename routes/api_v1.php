<?php
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\TenantsController;
use App\Http\Controllers\Api\V1\UserBookingsController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;
// Public routes: no token needed
Route::prefix('auth')->group(function () {
 Route::post('register', [AuthController::class, 'register']);
 Route::post('login', [AuthController::class, 'login']);
});
// Protected routes: the auth:api middleware rejects requests without a valid token (401)
Route::middleware('auth:api')->group(function () {
 Route::prefix('auth')->group(function () {
 Route::post('logout', [AuthController::class, 'logout']);
 Route::get('me', [AuthController::class, 'me']);
 Route::post('refresh', [AuthController::class, 'refresh']);
 });
 Route::apiResource('bookings', BookingController::class)->only(['index', 'show', 'store',
'destroy']);
 // PUT replaces the whole booking (our own method name: replace)
 Route::put('bookings/{booking}', [BookingController::class, 'replace']);
 // PATCH updates only the fields that were sent
 Route::patch('bookings/{booking}', [BookingController::class, 'update']);
 // Tenants are read only: list and show
 Route::apiResource('tenants', TenantsController::class)->only(['index', 'show']);
 // Payments: clients manage their own, the admin manages and verifies all
 Route::apiResource('payments', PaymentController::class)->except(['update']);
 Route::put('payments/{payment}', [PaymentController::class, 'replace']);
 Route::patch('payments/{payment}', [PaymentController::class, 'update']);
 // Rooms: everyone may list and show, only the admin may create, replace, update and delete
 Route::apiResource('rooms', RoomController::class)->except(['update']);
 Route::put('rooms/{room}', [RoomController::class, 'replace']);
 Route::patch('rooms/{room}', [RoomController::class, 'update']);
 // Users (management): list, create, show and delete use the resource routes
 Route::apiResource('users', UserController::class)->except(['update']);
 Route::put('users/{user}', [UserController::class, 'replace']);
 Route::patch('users/{user}', [UserController::class, 'update']);
 // Bookings of one user: /users/{user}/bookings
 Route::apiResource('users.bookings', UserBookingsController::class)
 ->only(['index', 'store', 'destroy'])
 ->scoped(); // the booking must belong to the user in the URL (otherwise 404)
 // PUT and PATCH use our own method names, so they are registered by hand
 Route::put('users/{user}/bookings/{booking}', [UserBookingsController::class, 'replace'])
 ->scopeBindings();
 Route::patch('users/{user}/bookings/{booking}', [UserBookingsController::class, 'update'])
 ->scopeBindings();
});