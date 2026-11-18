<?php

namespace App\Models;

use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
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

 /**
 * Query scope: Room::filter($filters) applies the filters sent in the URL.
 */
 public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
 {
 return $filters->apply($builder);
 }
}