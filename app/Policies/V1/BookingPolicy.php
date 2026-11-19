<?php
namespace App\Policies\V1;
use App\Models\Booking;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
* Authorization rules for bookings. Each method returns true (allowed) or false (denied).
* The rules read the abilities stored in the user's JWT.
*/
class BookingPolicy
{
    /**
 * May this user see this booking?
 */
 public function view(User $user, Booking $booking): bool
 {
 // Broad ability (admin): any booking
 if ($user->tokenCan(Abilities::ViewBooking)) {
 return true;
 }
 // "Own" ability (client): only a booking the user owns
 if ($user->tokenCan(Abilities::ViewOwnBooking)) {
 return $user->id === $booking->user_id;
 }
 return false;
 }
 
 /**
 * May this user create a booking? Needs the broad or the "own" create ability.
 */
 public function store(User $user): bool
 {
 return $user->tokenCan(Abilities::CreateBooking)
 || $user->tokenCan(Abilities::CreateOwnBooking);
 }
 /**
 * May this user update this booking (PATCH)?
 */
 public function update(User $user, Booking $booking): bool
 {
 // Broad ability (admin): any booking
 if ($user->tokenCan(Abilities::UpdateBooking)) {
 return true;
 }
 // "Own" ability (client): only a booking the user owns
 if ($user->tokenCan(Abilities::UpdateOwnBooking)) {
 return $user->id === $booking->user_id;
 }
 return false;
 }
 /**
 * May this user replace this booking (PUT)? Admin only.
 */
 public function replace(User $user, Booking $booking): bool
 {
 return $user->tokenCan(Abilities::ReplaceBooking);
 }
 /**
 * May this user delete this booking?
 */
 public function delete(User $user, Booking $booking): bool
 {
 // Broad ability (admin): any booking
 if ($user->tokenCan(Abilities::DeleteBooking)) {
 return true;
 }
 // "Own" ability (client): only a booking the user owns
 if ($user->tokenCan(Abilities::DeleteOwnBooking)) {
 return $user->id === $booking->user_id;
 }
 return false;
 }
}