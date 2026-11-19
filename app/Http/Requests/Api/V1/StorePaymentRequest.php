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
 /**
 * Validation rules for creating a booking (deny by default).
 * Null-safe (?->) so Scribe can read the rules while no user is logged in.
 */
 public function rules(): array
 {
 // Where the tenant id comes from: the body on /bookings,
 // or the URL (merged into "user" below) on /users/{user}/bookings
 $tenantIdAttr = $this->routeIs('bookings.store')
 ? 'data.relationships.tenant.data.id'
 : 'user';
 $user = $this->user();
 $tenantRule = 'required|integer|exists:users,id';
 $rules = [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.moveInDate' => 'required|date',
 'data.attributes.notes' => 'required|string',
 // Default: a new booking always starts as "pending"
 'data.attributes.status' => 'sometimes|string|in:pending',
 // Default: the tenant must be the logged-in user
 $tenantIdAttr => $user ? $tenantRule . '|size:' . $user->id : $tenantRule,
 // Only rooms whose status is "available" can be booked
 'data.relationships.room.data.id' => [
 'required',
 'integer',
 Rule::exists('rooms', 'id')->where('status', 'available'),
 ],
 ];
 // Only the broad ability (admin) lifts both restrictions
 if ($user?->tokenCan(Abilities::CreateBooking)) {
 $rules[$tenantIdAttr] = $tenantRule;
 $rules['data.attributes.status'] = 'sometimes|string|in:' . self::STATUSES;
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
 /**
 * Descriptions and examples shown in the Scribe documentation.
 */
 public function bodyParameters(): array
 {
 return [
 'data.attributes.moveInDate' => [
 'description' => 'The planned move-in date.',
 'example' => '2026-12-01',
 ],
 'data.attributes.notes' => [
 'description' => 'Notes for the admin.',
 'example' => 'I will move in with one bag.',
 ],
 'data.attributes.status' => [
 'description' => 'Clients may only send pending; the admin may send any
status.',
 'example' => 'pending',
 ],
 'data.relationships.tenant.data.id' => [
 'description' => 'The tenant (user) id. Clients must use their own id.',
 'example' => 12,
 ],
 'data.relationships.room.data.id' => [
 'description' => 'An available room id.',
 'example' => 3,
 ],
 ];
 }
}