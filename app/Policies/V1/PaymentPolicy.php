<?php
namespace App\Policies\V1;
use App\Models\Payment;
use App\Models\User;
use App\Permissions\V1\Abilities;
/**
* Authorization rules for payments. The owner of a payment is the tenant of its booking.
* A client may only edit or delete a payment while it is still "pending";
* once the admin has verified or rejected it, it is locked.
*/
class PaymentPolicy
{
 public function view(User $user, Payment $payment): bool
 {
 if ($user->tokenCan(Abilities::ViewPayment)) {
 return true;
 }
 if ($user->tokenCan(Abilities::ViewOwnPayment)) {
 return $this->owns($user, $payment);
 }
 return false;
 }
 public function store(User $user): bool
 {
 return $user->tokenCan(Abilities::CreatePayment)
 || $user->tokenCan(Abilities::CreateOwnPayment);
 }
 public function update(User $user, Payment $payment): bool
 {
 if ($user->tokenCan(Abilities::UpdatePayment)) {
 return true;
 }
 if ($user->tokenCan(Abilities::UpdateOwnPayment)) {
 return $this->owns($user, $payment) && $payment->status === 'pending';
 }
 return false;
 }
 public function replace(User $user, Payment $payment): bool
 {
 return $user->tokenCan(Abilities::ReplacePayment);
 }
 public function delete(User $user, Payment $payment): bool
 {
 if ($user->tokenCan(Abilities::DeletePayment)) {
 return true;
 }
 if ($user->tokenCan(Abilities::DeleteOwnPayment)) {
 return $this->owns($user, $payment) && $payment->status === 'pending';
 }
 return false;
 }
 private function owns(User $user, Payment $payment): bool
 {
 return $payment->booking->user_id === $user->id;
 }
}