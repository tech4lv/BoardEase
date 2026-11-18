<?php
namespace App\Http\Filters\V1;
/**
* The filters allowed on the rooms endpoints.
*/
class RoomFilter extends QueryFilter
{
    // The columns clients may sort rooms by
 protected array $sortable = [
 'status',
 'type',
 'capacity',
 'roomNumber' => 'room_number',
 'monthlyRate' => 'monthly_rate',
 'createdAt' => 'created_at',
 ];

 // ?status=available or ?status=available,maintenance
 public function status($value)
 {
 return $this->builder->whereIn('status', explode(',', $value));
 }
 // ?type=single or ?type=single,double
 public function type($value)
 {
 return $this->builder->whereIn('type', explode(',', $value));
 }
 // ?roomNumber=R-1* (wildcard search)
 public function roomNumber($value)
 {
 return $this->builder->where('room_number', 'like', str_replace('*', '%', $value));
 }
 // ?monthlyRate=3000 (exact) or ?monthlyRate=2500,4000 (range min,max)
 public function monthlyRate($value)
 {
 $rates = explode(',', $value);
 if (count($rates) > 1) {
 return $this->builder->whereBetween('monthly_rate', $rates);
 }
 return $this->builder->where('monthly_rate', $value);
 }
 // ?capacity=2 (rooms that fit at least 2 tenants)
 public function capacity($value)
 {
 return $this->builder->where('capacity', '>=', (int) $value);
 }
}