<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
    public function index()
    {
        if ($this->include('bookings')) {
         return UserResource::collection(User::with('bookings')->has('bookings')->paginate());
        }
        return UserResource::collection(User::has('bookings')->paginate());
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