<?php
namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;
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
 * Validation rules for updating a booking (deny by default).
 * "sometimes" means: validate this field only if it was sent.
 */
 public function rules(): array
 {
 $rules = [
 'data.attributes.moveInDate' => 'sometimes|date',
 'data.attributes.notes' => 'sometimes|string',
 // Default: a client may only cancel
 'data.attributes.status' => 'sometimes|string|in:cancelled',
 // Default: nobody may move the booking to another tenant
 'data.relationships.tenant.data.id' => 'prohibited',
 'data.relationships.room.data.id' => 'sometimes|integer|exists:rooms,id',
 ];
 // Only the broad ability (admin) lifts the restrictions
 if ($this->user()?->tokenCan(Abilities::UpdateBooking)) {
 $rules['data.relationships.tenant.data.id'] = 'sometimes|integer|exists:users,id';
 $rules['data.attributes.status'] = 'sometimes|string|in:' . self::STATUSES;
 }
 return $rules;
 }
}