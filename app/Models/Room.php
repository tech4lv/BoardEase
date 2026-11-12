<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
/**
* A room in the boarding house. Rooms are managed by the admin.
*/
#[Fillable(['room_number', 'type', 'capacity', 'monthly_rate', 'status', 'description'])]
class Room extends Model
{
 use HasFactory;
 protected function casts(): array
 {
 return [
 'capacity' => 'integer',
 'monthly_rate' => 'decimal:2',
 ];
 }
 /**
 * Every booking made for this room.
 */
 public function bookings(): HasMany
 {
 return $this->hasMany(Booking::class);
 }
}