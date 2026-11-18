<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\TenantFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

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
        if ($this->include('bookings')) {
            return new UserResource($tenant->load('bookings'));
        }
        return new UserResource($tenant);
    }
}