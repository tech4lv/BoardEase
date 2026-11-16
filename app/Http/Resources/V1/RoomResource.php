<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* Transforms a Room model into the JSON structure our API returns.
*/
class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'room',
            'id' => $this->id,
            'attributes' => [
                'roomNumber' => $this->room_number,
                'type' => $this->type,
                'capacity' => $this->capacity,
                'monthlyRate' => $this->monthly_rate,
                'status' => $this->status,
                
                // Shown on the detail page only: hidden on the list endpoint
                'description' => $this->when(
                    ! $request->routeIs('rooms.index'),
                    $this->description
                ),
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'links' => [
                'self' => route('rooms.show', ['room' => $this->id]),
            ],
        ];
    }
}