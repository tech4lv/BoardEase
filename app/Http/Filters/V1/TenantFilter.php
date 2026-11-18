<?php
namespace App\Http\Filters\V1;
/**
* The filters allowed on the tenants and users endpoints.
*/
class TenantFilter extends QueryFilter
{
    // The columns clients may sort users by
 protected array $sortable = [
 'name',
 'email',
 'createdAt' => 'created_at',
 'updatedAt' => 'updated_at',
 ];
 
 // ?id=1,2,3 (one or several ids)
 public function id($value)
 {
 return $this->builder->whereIn('id', explode(',', $value));
 }
 // ?name=*juan* (the * wildcard becomes SQL's % in a LIKE search)
 public function name($value)
 {
 return $this->builder->where('name', 'like', str_replace('*', '%', $value));
 }
 // ?email=*@gmail.com (wildcard search)
 public function email($value)
 {
 return $this->builder->where('email', 'like', str_replace('*', '%', $value));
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
 // ?include=bookings loads each user's bookings (allowed relationships only)
 public function include($value)
 {
 $allowed = array_intersect(explode(',', $value), ['bookings']);
 return $this->builder->with($allowed);
 }
}