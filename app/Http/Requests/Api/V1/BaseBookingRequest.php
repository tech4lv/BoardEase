<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Foundation\Http\FormRequest;
/**
* Shared by every booking request (store, replace, update).
*/
class BaseBookingRequest extends FormRequest
{
 // The allowed booking statuses, used in the validation rules
 public const STATUSES = 'pending,approved,rejected,cancelled';
 /**
 * Converts the nested JSON:API payload into database columns.
 * Only keys that were actually sent are returned, which is what makes PATCH work.
 *
 * Example: data.attributes.moveInDate -> move_in_date
 */
 public function mappedAttributes(array $otherAttributes = []): array
 {
 // JSON path in the request => column in the bookings table
 $attributeMap = array_merge([
 'data.attributes.moveInDate' => 'move_in_date',
 'data.attributes.notes' => 'notes',
 'data.attributes.status' => 'status',
 'data.relationships.tenant.data.id' => 'user_id',
 'data.relationships.room.data.id' => 'room_id',
 ], $otherAttributes);
 $attributesToUpdate = [];
 foreach ($attributeMap as $key => $attribute) {
 // Keep the value only if the client sent that field
 if ($this->has($key)) {
 $attributesToUpdate[$attribute] = $this->input($key);
 }
 }
 return $attributesToUpdate;
 }
 /**
 * Custom validation messages. The key format is "field.rule".
 */
 public function messages(): array
 {
 return [
 'data.attributes.status.in' => 'The data.attributes.status value is invalid.
Please use pending, approved, rejected or cancelled.',
 'data.relationships.room.data.id.exists' => 'The selected room does not exist or
is not available.',
 ];
 }
}