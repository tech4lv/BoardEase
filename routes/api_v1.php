<?php
use App\Http\Controllers\Api\V1\BookingController;

use Illuminate\Support\Facades\Route;
// GET /api/v1/bookings -> BookingController@index
Route::apiResource('bookings', BookingController::class)->only(['index']);