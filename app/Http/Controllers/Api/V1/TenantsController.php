<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\TenantFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Permissions\V1\Abilities;
/**
* Read-only view of the users who have made bookings (the "tenants").
*/
class TenantsController extends APIController
{
 /**
 * GET /api/v1/tenants
 * Lists only users who have at least one booking, 15 per page.
 */
 public function index(TenantFilter $filters)
 {
 // Deny by default: only the admin may list the tenants (names and emails are private)
 if (! request()->user()->tokenCan(Abilities::ViewUser)) {
 return $this->notAuthorized('You are not authorized to view those resources.');
 }
 // Tenants only, with the filters from the URL applied
 return UserResource::collection(
 User::has('bookings')->filter($filters)->paginate()
 );
 }
 /**
 * GET /api/v1/tenants/{tenant}
 * Returns one tenant. ?include=bookings also loads the tenant's bookings.
 */
 public function show(User $tenant)
 {
 // The admin may see any tenant; a client only their own profile
 if (! request()->user()->tokenCan(Abilities::ViewUser) && request()->user()->id !==
$tenant->id) {
 return $this->notAuthorized('You are not authorized to view that resource.');
 }
 if ($this->include('bookings')) {
 return new UserResource($tenant->load('bookings'));
 }
 return new UserResource($tenant);
 }
}