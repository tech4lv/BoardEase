<?php

namespace App\Http\Controllers\Api\V1;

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
     */

    public function index()
    {
     return RoomResource::collection(Room::paginate());
    }

    /**
     * GET /api/v1/rooms/{room}
     */

    public function show(Room $room)
    {
        return new RoomResource($room);
    }
}