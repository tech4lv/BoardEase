<?php
namespace App\Http\Requests\Api\V1;
use Illuminate\Foundation\Http\FormRequest;
/**
* Shared by every room request (store, replace, update).
*/
class BaseRoomRequest extends FormRequest
{
 public const TYPES = 'single,double,shared';
 public const STATUSES = 'available,occupied,maintenance';
 /**
 * Converts the nested JSON:API payload into columns of the rooms table.
 * Only keys that were actually sent are returned.
 */
 public function mappedAttributes(array $otherAttributes = []): array
 {
 $attributeMap = array_merge([
 'data.attributes.roomNumber' => 'room_number',
 'data.attributes.type' => 'type',
 'data.attributes.capacity' => 'capacity',
 'data.attributes.monthlyRate' => 'monthly_rate',
 'data.attributes.status' => 'status',
 'data.attributes.description' => 'description',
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
 'data.attributes.type.in' => 'The data.attributes.type value is invalid. Please
use single, double or shared.',
 'data.attributes.status.in' => 'The data.attributes.status value is invalid.
Please use available, occupied or maintenance.',
 ];
 }
}