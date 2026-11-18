<?php
namespace App\Policies\V1;
use App\Models\Booking;
use App\Models\User;
/**
* Authorization rules for bookings. Each method returns true (allowed) or false (denied).
* For now the only rule is ownership; Step 20 adds admin abilities.
*/
class BookingPolicy
{
 // May this user replace (PUT) this booking? Only its owner.
 public function replace(User $user, Booking $booking): bool
 {
 return $user->id === $booking->user_id;
 }
 // May this user update (PATCH) this booking? Only its owner.
 public function update(User $user, Booking $booking): bool
 {
 return $user->id === $booking->user_id;
 }
 // May this user delete this booking? Only its owner.
 public function delete(User $user, Booking $booking): bool
 {
 return $user->id === $booking->user_id;
 }
}