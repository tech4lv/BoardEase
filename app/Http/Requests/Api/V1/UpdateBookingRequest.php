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
 * "sometimes" means: validate this field only if it was sent.
 */
 public function rules(): array
 {
 $rules = [
 'data.attributes.moveInDate' => 'sometimes|date',
 'data.attributes.notes' => 'sometimes|string',
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 'data.relationships.tenant.data.id' => 'sometimes|integer|exists:users,id',
 'data.relationships.room.data.id' => 'sometimes|integer|exists:rooms,id',
 ];

 // A client who may only update their own bookings cannot move the booking
 // to another tenant, and may only change the status to "cancelled".
 if ($this->user()->tokenCan(Abilities::UpdateOwnBooking)) {
 $rules['data.relationships.tenant.data.id'] = 'prohibited';
 $rules['data.attributes.status'] = 'sometimes|string|in:cancelled';
 }
 return $rules;
 
 }
}