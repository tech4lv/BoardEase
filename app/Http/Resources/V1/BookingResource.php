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
            'notes' => $this->notes,
            'status' => $this->status,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ],
        // Related objects: only their ids for now
        'relationships' => [
             'tenant' => [
                'data' => [
                    'type' => 'user',
                     'id' => $this->user_id,
                ],
             ],
            'room' => [
              'data' => [
                'type' => 'room',
                 'id' => $this->room_id,
                ],
             ],
        ],
    // Link to this booking
     'links' => [
         'self' => route('bookings.show', ['booking' => $this->id]),
         ],
     ];
     }
}