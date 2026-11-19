<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Foundation\Http\FormRequest;
/**
* Shared by every payment request (store, replace, update).
*/
class BasePaymentRequest extends FormRequest
{
 public const METHODS = 'cash,gcash,bank_transfer';
 public const STATUSES = 'pending,verified,rejected';
 /**
 * Converts the nested JSON:API payload into columns of the payments table.
 */
 public function mappedAttributes(array $otherAttributes = []): array
 {
 $attributeMap = array_merge([
 'data.attributes.amount' => 'amount',
 'data.attributes.method' => 'method',
 'data.attributes.referenceNumber' => 'reference_number',
 'data.attributes.paidOn' => 'paid_on',
 'data.attributes.status' => 'status',
 'data.relationships.booking.data.id' => 'booking_id',
 ], $otherAttributes);
 $attributesToUpdate = [];
 foreach ($attributeMap as $key => $attribute) {
 if ($this->has($key)) {
 $attributesToUpdate[$attribute] = $this->input($key);
 }
 }
 return $attributesToUpdate;
 }
 public function messages(): array
 {
 return [
 'data.attributes.method.in' => 'The data.attributes.method value is invalid.
Please use cash, gcash or bank_transfer.',
 'data.attributes.status.in' => 'The data.attributes.status value is invalid or not
allowed for your account.',
 'data.relationships.booking.data.id.exists' => 'The selected booking does not
exist or is not yours.',
 ];
 }
}