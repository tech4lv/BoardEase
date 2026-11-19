<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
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
    // Where the tenant id comes from: the body on /bookings,
 // or the URL (merged into "user" below) on /users/{user}/bookings
 $tenantIdAttr = $this->routeIs('bookings.store')
 ? 'data.relationships.tenant.data.id'
 : 'user';

 $rules = [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.moveInDate' => 'required|date',
 'data.attributes.notes' => 'required|string',
 // Optional: a new booking is "pending" when no status is sent
 'data.attributes.status' => 'sometimes|string|in:' . self::STATUSES,
 $tenantIdAttr => 'required|integer|exists:users,id',
 // Only rooms whose status is "available" can be booked
 'data.relationships.room.data.id' => [
 'required',
 'integer',
 Rule::exists('rooms', 'id')->where('status', 'available'),
 ],
 ];
    // A client who may only create their own bookings must be the tenant
 // (size:12 means the id must equal 12, the logged-in user's id)
 // and cannot choose the status: a new booking always starts as "pending".
 $user = $this->user();
 if ($user->tokenCan(Abilities::CreateOwnBooking)) {
 $rules[$tenantIdAttr] .= '|size:' . $user->id;
 $rules['data.attributes.status'] = 'sometimes|string|in:pending';
 }
 return $rules;

 }
 /**
 * Runs before validation. On /users/{user}/bookings the tenant id is in the URL,
 * so we copy it into a "user" field that the rules above can validate.
 */
 protected function prepareForValidation(): void
 {
 if ($this->routeIs('users.bookings.store')) {
 $this->merge([
 'user' => $this->route('user')->getKey(),
 ]);
 }
 }
}