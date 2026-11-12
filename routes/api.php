<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TEMPORARY: removed again in Step 7
Route::get('/bookings', function () {
 return \App\Models\Booking::all();
});
