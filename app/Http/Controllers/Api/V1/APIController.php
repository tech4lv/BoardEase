<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

/**
* Base class for the version 1 API controllers. Shared helpers live here.
*/

class APIController extends Controller
{
    // Gives every controller that extends this class the ok(), success() and error() helpers
    use ApiResponses;

    /**
     * Returns true when the client asked for a relationship with ?include=...
     * Example: /bookings?include=tenant -> include('tenant') is true.
     */
    public function include(string $relationship): bool
    {
        // Read the "include" query parameter (null when it is not in the URL)
        $param = request()->get('include');
        
        if (! isset($param)) {
            return false;
        }
        
        // ?include=tenant,room -> ['tenant', 'room']
        $includeValues = explode(',', strtolower($param));
        
        return in_array(strtolower($relationship), $includeValues);
    }
}