<?php
namespace App\Http\Requests\Api\V1;
/**
* Validates the body of POST /rooms.
*/
class StoreRoomRequest extends BaseRoomRequest
{
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 return [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.roomNumber' => 'required|string|max:20|unique:rooms,room_number',
 'data.attributes.type' => 'required|string|in:' . self::TYPES,
 'data.attributes.capacity' => 'required|integer|min:1|max:20',
 'data.attributes.monthlyRate' => 'required|numeric|min:0',
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 'data.attributes.description' => 'nullable|string',
 ];
 }
}