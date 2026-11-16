<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;

class BookingController extends APIController
{
    /**
     * GET /api/v1/bookings
     * Returns the bookings 15 per page. ?include=tenant,room loads the related data.
     */

 public function index()
 {
    $query = Booking::query();
    
    if ($this->include('tenant')) {
        $query->with('tenant');
    }

    if ($this->include('room')) {
        $query->with('room');
    }

    return BookingResource::collection($query->paginate());
 }

 /**
 * GET /api/v1/bookings/{booking}
 * Returns one booking. ?include=tenant,room loads the related data.
 * and answers 404 by itself when it does not exist.
 */
 public function show(Booking $booking)
 {
    if ($this->include('tenant')) {
        $booking->load('tenant');
    }

    if ($this->include('room')) {
        $booking->load('room');
    }

    return new BookingResource($booking);
 }

}
