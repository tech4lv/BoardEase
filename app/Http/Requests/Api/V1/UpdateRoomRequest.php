<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Validation\Rule;
/**
* Validates the body of PATCH /rooms/{room}: only the fields sent are checked.
*/
class UpdateRoomRequest extends BaseRoomRequest
{
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 return [
 'data.attributes.roomNumber' => [
 'sometimes',
 'string',
 'max:20',
 Rule::unique('rooms', 'room_number')->ignore($this->route('room')),
 ],
 'data.attributes.type' => 'sometimes|string|in:' . self::TYPES,
 'data.attributes.capacity' => 'sometimes|integer|min:1|max:20',
 'data.attributes.monthlyRate' => 'sometimes|numeric|min:0',
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 'data.attributes.description' => 'sometimes|nullable|string',
 ];
 }
}