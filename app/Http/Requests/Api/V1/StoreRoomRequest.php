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
 /**
 * Descriptions and examples shown in the Scribe documentation.
 */
 public function bodyParameters(): array
 {
 return [
 'data.attributes.roomNumber' => [
 'description' => 'A unique room number.',
 'example' => 'A-101',
 ],
 'data.attributes.type' => [
 'description' => 'single, double or shared.',
 'example' => 'single',
 ],
 'data.attributes.capacity' => [
 'description' => 'Number of tenants the room fits.',
 'example' => 1,
 ],
 'data.attributes.monthlyRate' => [
 'description' => 'Monthly rent in pesos.',
 'example' => 3500,
 ],
 'data.attributes.status' => [
 'description' => 'available, occupied or maintenance.',
 'example' => 'available',
 ],
 'data.attributes.description' => [
 'description' => 'Optional description.',
 'example' => 'Near the window',
 ],
 ];
 }
}