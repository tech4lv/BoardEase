<?php
namespace App\Http\Requests\Api\V1;
use App\Permissions\V1\Abilities;
/**
* Validates the body of PATCH /payments/{payment} (deny by default).
*/
class UpdatePaymentRequest extends BasePaymentRequest
{
 public function authorize(): bool
 {
 return true;
 }
 public function rules(): array
 {
 $rules = [
 'data.attributes.amount' => 'sometimes|numeric|min:1',
 'data.attributes.method' => 'sometimes|string|in:' . self::METHODS,
 'data.attributes.referenceNumber' => 'sometimes|nullable|string|max:50',
 'data.attributes.paidOn' => 'sometimes|date|before_or_equal:today',
 // Default: only the admin verifies or rejects a payment
 'data.attributes.status' => 'prohibited',
 // Default: a payment cannot be moved to another booking
 'data.relationships.booking.data.id' => 'prohibited',
 ];
 if ($this->user()?->tokenCan(Abilities::UpdatePayment)) {
 $rules['data.attributes.status'] = 'sometimes|string|in:' . self::STATUSES;
 $rules['data.relationships.booking.data.id'] =
'sometimes|integer|exists:bookings,id';
 }
 return $rules;
 }
}