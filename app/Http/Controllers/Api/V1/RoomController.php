<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\RoomFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\RoomResource;
use App\Models\Room;

/**
 * Rooms of the boarding house. Read-only for now; Step 24 adds create, update and delete.
 */

class RoomController extends APIController
{
    /**
     * GET /api/v1/rooms
     * Applies the filters from the URL (?status=available, ?type=single, ?monthlyRate=2500,4000 ...)
    */

    public function index(RoomFilter $filters)
    {
        return RoomResource::collection(Room::filter($filters)->paginate());
    }


    /**
     * GET /api/v1/rooms/{room}
     */

    public function show(Room $room)
    {
        return new RoomResource($room);
    }
}