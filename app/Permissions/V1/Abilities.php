<?php
namespace App\Permissions\V1;
use App\Models\User;
/**
* Every ability name in one place, plus the rule that decides who receives which.
* Format: resource:action. "own" means "only for things I own".
*/
final class Abilities
{
 // Booking abilities
 public const ViewBooking = 'booking:view';
 public const ViewOwnBooking = 'booking:own:view';
 public const CreateBooking = 'booking:create';
 public const CreateOwnBooking = 'booking:own:create';
 public const UpdateBooking = 'booking:update';
 public const UpdateOwnBooking = 'booking:own:update';
 public const ReplaceBooking = 'booking:replace';
 public const DeleteBooking = 'booking:delete';
 public const DeleteOwnBooking = 'booking:own:delete';
 // Payment abilities
 public const ViewPayment = 'payment:view';
 public const ViewOwnPayment = 'payment:own:view';
 public const CreatePayment = 'payment:create';
 public const CreateOwnPayment = 'payment:own:create';
 public const UpdatePayment = 'payment:update';
 public const UpdateOwnPayment = 'payment:own:update';
 public const ReplacePayment = 'payment:replace';
 public const DeletePayment = 'payment:delete';
 public const DeleteOwnPayment = 'payment:own:delete';
 // Room management abilities (admin only)
 public const CreateRoom = 'room:create';
 public const UpdateRoom = 'room:update';
 public const ReplaceRoom = 'room:replace';
 public const DeleteRoom = 'room:delete';
 // User management abilities (admin only)
 public const ViewUser = 'user:view';
 public const CreateUser = 'user:create';
 public const UpdateUser = 'user:update';
 public const ReplaceUser = 'user:replace';
 public const DeleteUser = 'user:delete';
 /**
 * Returns the list of abilities a user receives. The list is written into the
 * JWT at login, so the policies can read it without querying the database.
 */
 public static function getAbilities(User $user): array
 {
 // The admin may act on any booking
 if ($user->is_admin) {
 return [
 self::ViewBooking,
 self::CreateBooking,
 self::UpdateBooking,
 self::ReplaceBooking,
 self::DeleteBooking,
 self::ViewUser,
 self::CreateUser,
 self::UpdateUser,
 self::ReplaceUser,
 self::DeleteUser,
 self::CreateRoom,
 self::UpdateRoom,
 self::ReplaceRoom,
 self::DeleteRoom,
 self::ViewPayment,
 self::CreatePayment,
 self::UpdatePayment,
 self::ReplacePayment,
 self::DeletePayment,
 ];
 }
 // Clients (tenants) may only act on their own bookings and payments
 return [
 self::ViewOwnBooking,
 self::CreateOwnBooking,
 self::UpdateOwnBooking,
 self::DeleteOwnBooking,
 self::ViewOwnPayment,
 self::CreateOwnPayment,
 self::UpdateOwnPayment,
 self::DeleteOwnPayment,
 ];
 }
}