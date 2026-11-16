<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;

class BookingController extends Controller
{
 /**
 * GET /api/v1/bookings
 * Returns the bookings 15 per page (?page=2 for the next page).
 */
 public function index()
 {
    return BookingResource::collection(Booking::paginate());
 }

 /**
 * GET /api/v1/bookings/{booking}
 * Returns one booking. Laravel loads it from the URL (route model binding)
 * and answers 404 by itself when it does not exist.
 */
 public function show(Booking $booking)
 {
    return new BookingResource($booking);
 }

}
