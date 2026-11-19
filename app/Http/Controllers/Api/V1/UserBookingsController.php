<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookingFilter;

use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;
use App\Models\User;
use App\Permissions\V1\Abilities;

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
    // A client may only list their own bookings: /users/{their id}/bookings
 if (! request()->user()->tokenCan(Abilities::ViewBooking) && request()->user()->id !==
$user->id) {
 return $this->notAuthorized('You are not authorized to view those resources.');
 }

 return BookingResource::collection(
 Booking::where('user_id', $user->id)->filter($filters)->paginate()
 );
 }
}