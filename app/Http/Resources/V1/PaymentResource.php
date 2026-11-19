<?php
namespace App\Http\Resources\V1;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
/**
* Transforms a Payment model into the JSON structure our API returns.
*/
class PaymentResource extends JsonResource
{
 public function toArray(Request $request): array
 {
 return [
 'type' => 'payment',
 'id' => $this->id,
 'attributes' => [
 'amount' => $this->amount,
 'method' => $this->method,
 'referenceNumber' => $this->reference_number,
 'paidOn' => $this->paid_on?->format('Y-m-d'),
 'status' => $this->status,
 'createdAt' => $this->created_at,
 'updatedAt' => $this->updated_at,
 ],
 'relationships' => [
 'booking' => [
 'data' => [
 'type' => 'booking',
 'id' => $this->booking_id,
 ],
 'links' => [
 'self' => route('bookings.show', ['booking' => $this->booking_id]),
 ],
 ],
 ],
 // Present only when requested with ?include=booking
 'includes' => [
 'booking' => new BookingResource($this->whenLoaded('booking')),
 ],
 'links' => [
 'self' => route('payments.show', ['payment' => $this->id]),
 ],
 ];
 }
}