<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
* Transforms a User model into the JSON structure our API returns.
*/

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                // These fields appear only on the tenants and users endpoints
                $this->mergeWhen($request->routeIs(['tenants.*', 'users.*']), [
                    'emailVerifiedAt' => $this->email_verified_at,
                    'createdAt' => $this->created_at,
                    'updatedAt' => $this->updated_at,
                ]),
            ],
            // The user's bookings, present only when requested with ?include=bookings
            'includes' => BookingResource::collection($this->whenLoaded('bookings')),
            // Link to this user
            'links' => [
                'self' => route('tenants.show', ['tenant' => $this->id]),
            ],
        ];
    }
}