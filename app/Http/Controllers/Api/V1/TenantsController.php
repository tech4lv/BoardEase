<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
* Read-only view of the users who have made bookings (the "tenants").
*/

class TenantsController extends Controller
{
 /**
 * GET /api/v1/tenants
 * Lists only users who have at least one booking, 15 per page.
 */
    public function index()
    {
        return UserResource::collection(User::has('bookings')->paginate());
    }
 /**
 * GET /api/v1/tenants/{tenant}
 * Returns one tenant (route model binding loads the User).
 */
    public function show(User $tenant)
    {
        return new UserResource($tenant);
    }
}