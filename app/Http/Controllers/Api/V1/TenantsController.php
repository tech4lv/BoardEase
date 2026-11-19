<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\TenantFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Permissions\V1\Abilities;
/**
* @group Tenants
*
* Tenant profiles. The admin may list every tenant; a client may only view their own profile.
*/
class TenantsController extends APIController
{
 /**
 * List tenants
 *
 * GET /api/v1/tenants
 * Lists only users who have at least one booking, 15 per page.
 *
 * @queryParam name string Filter by name. Use * as a wildcard. Example: *Juan*
 * @queryParam email string Filter by email. Example: client@boardease.com
 * @queryParam include string Include related data: bookings. Example: bookings
 * @queryParam sort string Sort by name, email or createdAt. Example: name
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