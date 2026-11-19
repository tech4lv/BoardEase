<?php
namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;
/**
* Validates the body of POST /payments (deny by default).
*/
class StorePaymentRequest extends BasePaymentRequest
{
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 $user = $this->user();
 $rules = [
 'data' => 'required|array',
 'data.attributes' => 'required|array',
 'data.attributes.amount' => 'required|numeric|min:1',
 'data.attributes.method' => 'required|string|in:' . self::METHODS,
 // GCash and bank transfers need a reference number
 'data.attributes.referenceNumber' =>
'nullable|string|max:50|required_unless:data.attributes.method,cash',
 'data.attributes.paidOn' => 'required|date|before_or_equal:today',
 // Default: a new payment always starts as "pending"
 'data.attributes.status' => 'sometimes|string|in:pending',
 // Default: the booking must belong to the logged-in user
 'data.relationships.booking.data.id' => [
 'required',
 'integer',
 Rule::exists('bookings', 'id')->where('user_id', $user?->id),
 ],
 ];
 // Only the broad ability (admin) may record payments for any booking and set the status
 if ($user?->tokenCan(Abilities::CreatePayment)) {
 $rules['data.relationships.booking.data.id'] =
'required|integer|exists:bookings,id';
 $rules['data.attributes.status'] = 'sometimes|string|in:' . self::STATUSES;
 }
 return $rules;
 }
}