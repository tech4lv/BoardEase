<?php
namespace App\Http\Requests\Api\V1;
/**
* Validates the body of PATCH /bookings/{booking}: only the fields sent are checked.
*/
class UpdateBookingRequest extends BaseBookingRequest
{
 public function authorize(): bool
 {
 return true;
 }
 /**
 * "sometimes" means: validate this field only if it was sent.
 */
 public function rules(): array
 {
 return [
 'data.attributes.moveInDate' => 'sometimes|date',
 'data.attributes.notes' => 'sometimes|string',
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 'data.relationships.tenant.data.id' => 'sometimes|integer|exists:users,id',
 'data.relationships.room.data.id' => 'sometimes|integer|exists:rooms,id',
 ];
 }
}