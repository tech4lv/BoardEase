<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Validation\Rule;
/**
* Validates the body of POST /bookings.
*/
class StoreBookingRequest extends BaseBookingRequest
{
 /**
 * Who may send this request is decided later by BookingPolicy (Step 19),
 * so this class always allows it.
 */
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 return [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.moveInDate' => 'required|date',
 'data.attributes.notes' => 'required|string',
 // Optional: a new booking is "pending" when no status is sent
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 'data.relationships.tenant.data.id' => 'required|integer|exists:users,id',
 // Only rooms whose status is "available" can be booked
 'data.relationships.room.data.id' => [
 'required',
 'integer',
 Rule::exists('rooms', 'id')->where('status', 'available'),
 ],
 ];
 }
}