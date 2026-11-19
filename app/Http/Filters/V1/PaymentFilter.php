<?php
namespace App\Http\Filters\V1;
/**
* The filters allowed on the payments endpoint.
*/
class PaymentFilter extends QueryFilter
{
 protected array $sortable = [
 'amount',
 'status',
 'paidOn' => 'paid_on',
 'createdAt' => 'created_at',
 'updatedAt' => 'updated_at',
 ];
 // ?status=pending or ?status=verified,rejected
 public function status($value)
 {
 return $this->builder->whereIn('status', explode(',', $value));
 }
 // ?method=gcash or ?method=gcash,bank_transfer
 public function method($value)
 {
 return $this->builder->whereIn('method', explode(',', $value));
 }
 // ?booking=7 or ?booking=7,8
 public function booking($value)
 {
 return $this->builder->whereIn('booking_id', explode(',', $value));
 }
 // ?paidOn=2026-11-01 or ?paidOn=2026-11-01,2026-11-30
 public function paidOn($value)
 {
 return $this->filterDate('paid_on', $value);
 }
 // ?createdAt=2026-11-01 or ?createdAt=from,to
 public function createdAt($value)
 {
 return $this->filterDate('created_at', $value);
 }
 // ?include=booking
 public function include($value)
 {
 $allowed = array_intersect(explode(',', $value), ['booking']);
 return $this->builder->with($allowed);
 }
}