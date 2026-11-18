<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookingFilter;
use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;
use App\Models\User;

/**
* Bookings that belong to one user: /api/v1/users/{user}/bookings
*/
class UserBookingsController extends APIController
{
 /**
 * GET /api/v1/users/{user}/bookings
 * Lists only this user's bookings. All BookingFilter parameters work here too.
 */
 public function index(User $user, BookingFilter $filters)
 {
 return BookingResource::collection(
 Booking::where('user_id', $user->id)->filter($filters)->paginate()
 );
 }
}