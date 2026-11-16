<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Booking model into the JSON structure our API returns.
*/

class BookingResource extends JsonResource
{

    /**
     * Build the array that becomes the JSON response.
    */
public function toArray(Request $request): array
 {
    return [
        // What kind of object this is
        'type' => 'booking',
        'id' => $this->id,
        // The booking's own fields, renamed to camelCase for the client
        'attributes' => [
            'moveInDate' => $this->move_in_date?->format('Y-m-d'),
            // Shown on the detail page only: hidden on the list endpoints
            'notes' => $this->when(
                ! $request->routeIs(['bookings.index', 'users.bookings.index']),
                $this->notes
            ),
            'status' => $this->status,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ],
        // Related objects: their ids plus a link to their own endpoint
        'relationships' => [
             'tenant' => [
                'data' => [
                    'type' => 'user',
                     'id' => $this->user_id,
                ],
                'links' => [
                     'self' => route('tenants.show', ['tenant' => $this->user_id]),
                ]
             ],
            'room' => [
              'data' => [
                'type' => 'room',
                 'id' => $this->room_id,
                ],
                'links' => [
                    'self' => route('rooms.show', ['room' => $this->room_id]),
                  ],
             ],
        ],
        // The related objects, present only when requested with ?include=tenant,room
        'includes' => [
            'tenant' => new UserResource($this->whenLoaded('tenant')),
            'room' => new RoomResource($this->whenLoaded('room')),
         ],
        // Link to this booking
            'links' => [
               'self' => route('bookings.show', ['booking' => $this->id]),
            ],
         ];
    }
}