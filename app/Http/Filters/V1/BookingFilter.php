<?php

namespace App\Http\Filters\V1;

/**
* The filters allowed on the bookings endpoints.
*/
class BookingFilter extends QueryFilter
{
    // The columns clients may sort bookings by
 protected array $sortable = [
 'status',
 'moveInDate' => 'move_in_date',
 'createdAt' => 'created_at',
 'updatedAt' => 'updated_at',
 ];

 // ?status=pending or ?status=pending,approved
 public function status($value)
 {
    return $this->builder->whereIn('status', explode(',', $value));
 }

 // ?room=3 or ?room=3,4 (room ids)
 public function room($value)
 {
    return $this->builder->whereIn('room_id', explode(',', $value));
 }

 // ?moveInDate=2026-12-01 or ?moveInDate=2026-12-01,2026-12-31
 public function moveInDate($value)
 {
    return $this->filterDate('move_in_date', $value);
 }

 // ?createdAt=2026-11-01 or ?createdAt=from,to
 public function createdAt($value)
 {
    return $this->filterDate('created_at', $value);
 }

 // ?updatedAt=2026-11-01 or ?updatedAt=from,to
 public function updatedAt($value)
 {
    return $this->filterDate('updated_at', $value);
 }

 /**
 * ?include=tenant,room loads the related data. Only relationship names on the
 * allowed list are accepted, so clients cannot request anything else.
 */

 public function include($value)
 {
    $allowed = array_intersect(explode(',', $value), ['tenant', 'room']);
    return $this->builder->with($allowed);
 }
}