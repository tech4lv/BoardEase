<?php
namespace App\Http\Requests\Api\V1;
/**
* Validates the body of PUT /bookings/{booking}: every field is required.
*/
class ReplaceBookingRequest extends BaseBookingRequest
{
 public function authorize(): bool
 {
 return true;
 }
 /**
 * PUT replaces the whole resource, so nothing may be missing.
 */
 public function rules(): array
 {
 return [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.moveInDate' => 'required|date',
 'data.attributes.notes' => 'required|string',
 'data.attributes.status' => 'required|string|in:' . self::STATUSES,
 'data.relationships' => 'required|array',
 'data.relationships.tenant.data.id' => 'required|integer|exists:users,id',
 'data.relationships.room.data.id' => 'required|integer|exists:rooms,id',
 ];
 }
}