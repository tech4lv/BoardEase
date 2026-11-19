<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\RoomFilter;
use App\Http\Requests\Api\V1\ReplaceRoomRequest;
use App\Http\Requests\Api\V1\StoreRoomRequest;
use App\Http\Requests\Api\V1\UpdateRoomRequest;
use App\Http\Resources\V1\RoomResource;
use App\Models\Room;
/**
* @group Rooms
*
* Rooms of the boarding house. Everyone may browse rooms; only the admin may create, replace,
update and delete them.
*/
class RoomController extends APIController
{
 /**
 * List rooms
 *
 * GET /api/v1/rooms
 * Applies the filters from the URL (?status=available, ?type=single, ?
monthlyRate=2500,4000 ...)
 *
 * @queryParam status string Filter by status (available, occupied, maintenance). Example:
available
 * @queryParam type string Filter by type (single, double, shared). Example: single,double
 * @queryParam roomNumber string Filter by room number. Use * as a wildcard. Example: R-1*
 * @queryParam monthlyRate string An exact rate, or a range as min,max. Example: 2500,4000
 * @queryParam capacity integer Minimum capacity. Example: 2
 * @queryParam sort string Sort by roomNumber, monthlyRate, capacity, createdAt. Example:
monthlyRate
 * @queryParam page integer The page number. Example: 1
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
 /**
 * POST /api/v1/rooms
 * Creates a room (needs room:create).
 */
 public function store(StoreRoomRequest $request)
 {
 if ($this->isAble('store', Room::class)) {
 return new RoomResource(Room::create($request->mappedAttributes()));
 }
 return $this->notAuthorized('You are not authorized to create that resource.');
 }
 /**
 * PUT /api/v1/rooms/{room}
 * Replaces the whole room (needs room:replace).
 */
 public function replace(ReplaceRoomRequest $request, Room $room)
 {
 if ($this->isAble('replace', $room)) {
 $room->update($request->mappedAttributes());
 return new RoomResource($room);
 }
 return $this->notAuthorized('You are not authorized to replace that resource.');
 }
 /**
 * PATCH /api/v1/rooms/{room}
 * Updates only the fields that were sent (needs room:update).
 */
 public function update(UpdateRoomRequest $request, Room $room)
 {
 if ($this->isAble('update', $room)) {
 $room->update($request->mappedAttributes());
 return new RoomResource($room);
 }
 return $this->notAuthorized('You are not authorized to update that resource.');
 }
 /**
 * DELETE /api/v1/rooms/{room}
 * Deletes the room (needs room:delete). A room that still has bookings
 * cannot be deleted: set its status to "maintenance" instead.
 */
 public function destroy(Room $room)
 {
 if (! $this->isAble('delete', $room)) {
 return $this->notAuthorized('You are not authorized to delete that resource.');
 }
 if ($room->bookings()->exists()) {
 return $this->error('This room still has bookings and cannot be deleted.', 409);
 }
 $room->delete();
 return $this->ok('Room successfully deleted');
 }
}