<?php
namespace App\Models;
use App\Http\Filters\V1\QueryFilter;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
/**
* A rent payment submitted by a tenant for one of their bookings.
*/
#[Fillable(['booking_id', 'amount', 'method', 'reference_number', 'paid_on', 'status'])]
class Payment extends Model
{
 use HasFactory;
 // A new payment waits for the admin to verify it
 protected $attributes = [
 'status' => 'pending',
 ];
 protected function casts(): array
 {
 return [
 'amount' => 'decimal:2',
 'paid_on' => 'date:Y-m-d',
 ];
 }
 /**
 * The booking this payment is for (the tenant is booking->tenant).
 */
 public function booking(): BelongsTo
 {
 return $this->belongsTo(Booking::class);
 }
 /**
 * Query scope: Payment::filter($filters) applies the filters sent in the URL.
 */
 public function scopeFilter(Builder $builder, QueryFilter $filters): Builder
 {
 return $filters->apply($builder);
 }
}