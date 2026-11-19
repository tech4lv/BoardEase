<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Validation\Rule;
/**
* Validates the body of PUT /rooms/{room}: every field is required.
*/
class ReplaceRoomRequest extends BaseRoomRequest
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
 'data.attributes.roomNumber' => [
 'required',
 'string',
 'max:20',
 // Unique, except for the room being replaced
 Rule::unique('rooms', 'room_number')->ignore($this->route('room')),
 ],
 'data.attributes.type' => 'required|string|in:' . self::TYPES,
 'data.attributes.capacity' => 'required|integer|min:1|max:20',
 'data.attributes.monthlyRate' => 'required|numeric|min:0',
 'data.attributes.status' => 'required|string|in:' . self::STATUSES,
 'data.attributes.description' => 'present|nullable|string',
 ];
 }
}