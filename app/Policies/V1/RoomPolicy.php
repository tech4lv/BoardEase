<?php
namespace App\Policies\V1;
use App\Models\Room;
use App\Models\User;
use App\Permissions\V1\Abilities;
/**
* Authorization rules for rooms. Everyone may read rooms;
* only the admin (room:* abilities) may change them.
*/
class RoomPolicy
{
 public function store(User $user): bool
 {
 return $user->tokenCan(Abilities::CreateRoom);
 }
 public function update(User $user, Room $room): bool
 {
 return $user->tokenCan(Abilities::UpdateRoom);
 }
 public function replace(User $user, Room $room): bool
 {
 return $user->tokenCan(Abilities::ReplaceRoom);
 }
 public function delete(User $user, Room $room): bool
 {
 return $user->tokenCan(Abilities::DeleteRoom);
 }
}