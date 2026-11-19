<?php
namespace App\Models;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
/**
* A room booking made by a tenant (client).
* Fillable lists the columns that may be mass assigned with Booking::create([...]).
*/
#[Fillable(['user_id', 'room_id', 'move_in_date', 'notes', 'status'])]
class Booking extends Model
{
 use HasFactory;
 // Default values for new bookings (used when the client does not send a status)
 protected $attributes = [
 'status' => 'pending',
 ];
 protected function casts(): array
 {
 return [
 'move_in_date' => 'date:Y-m-d',
 ];
 }
 /**
 * The tenant who made the booking (found through the user_id column).
 */
 public function tenant(): BelongsTo
 {
 return $this->belongsTo(User::class, 'user_id');
 }
 /**
 * The room that was booked.
 */
 public function room(): BelongsTo
 {
 return $this->belongsTo(Room::class);
 }
 /**
 * The rent payments made for this booking.
 */
 public function payments(): HasMany
 {
 return $this->hasMany(Payment::class);
 }
 /**
 * Query scope: Booking::filter($filters) applies the filters sent in the URL.
 */
 public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
 {
 return $filters->apply($builder);
 }
}