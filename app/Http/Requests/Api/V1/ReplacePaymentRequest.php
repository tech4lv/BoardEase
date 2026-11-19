<?php
namespace App\Http\Requests\Api\V1;
/**
* Validates the body of PUT /payments/{payment}: every field is required (admin only).
*/
class ReplacePaymentRequest extends BasePaymentRequest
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
 'data.attributes.amount' => 'required|numeric|min:1',
 'data.attributes.method' => 'required|string|in:' . self::METHODS,
 'data.attributes.referenceNumber' =>
'present|nullable|string|max:50|required_unless:data.attributes.method,cash',
 'data.attributes.paidOn' => 'required|date|before_or_equal:today',
 'data.attributes.status' => 'required|string|in:' . self::STATUSES,
 'data.relationships.booking.data.id' => 'required|integer|exists:bookings,id',
 ];
 }
}