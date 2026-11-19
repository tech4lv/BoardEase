<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\PaymentFilter;
use App\Http\Requests\Api\V1\ReplacePaymentRequest;
use App\Http\Requests\Api\V1\StorePaymentRequest;
use App\Http\Requests\Api\V1\UpdatePaymentRequest;
use App\Http\Resources\V1\PaymentResource;
use App\Models\Payment;
use App\Permissions\V1\Abilities;
/**
* @group Payments
*
* Rent payments. A client submits payments for their own bookings and may edit or delete them
while pending; the admin verifies or rejects them and manages every payment.
*/
class PaymentController extends APIController
{
 /**
 * List payments
 *
 * GET /api/v1/payments
 * Filters: ?status=pending, ?method=gcash, ?booking=7, ?paidOn=..., ?sort=-paidOn, ?
include=booking
 *
 * @queryParam status string Filter by status (pending, verified, rejected). Example:
pending
 * @queryParam method string Filter by method (cash, gcash, bank_transfer). Example: gcash
 * @queryParam booking string Filter by booking id. Example: 41
 * @queryParam paidOn string A date, or a range as from,to. Example: 2026-11-01,2026-11-30
 * @queryParam sort string Sort by amount, status, paidOn, createdAt or updatedAt.
Example: -paidOn
 * @queryParam include string Include related data: booking. Example: booking
 * @queryParam page integer The page number. Example: 1
 */
 public function index(PaymentFilter $filters)
 {
 $query = Payment::filter($filters);
 // Clients without the broad view ability only see payments for their own bookings
 if (! request()->user()->tokenCan(Abilities::ViewPayment)) {
 $query->whereHas('booking', fn ($booking) => $booking->where('user_id', request()-> user()->id));
 }
 return PaymentResource::collection($query->paginate());
 }
 /**
 * POST /api/v1/payments
 */
 public function store(StorePaymentRequest $request)
 {
 if ($this->isAble('store', Payment::class)) {
 return new PaymentResource(Payment::create($request->mappedAttributes()));
 }
 return $this->notAuthorized('You are not authorized to create that resource.');
 }
 /**
 * GET /api/v1/payments/{payment}
 */
 public function show(Payment $payment)
 {
 if (! $this->isAble('view', $payment)) {
 return $this->notAuthorized('You are not authorized to view that resource.');
 }
 if ($this->include('booking')) {
 $payment->load('booking');
 }
 return new PaymentResource($payment);
 }
 /**
 * PUT /api/v1/payments/{payment} (admin only)
 */
 public function replace(ReplacePaymentRequest $request, Payment $payment)
 {
 if ($this->isAble('replace', $payment)) {
 $payment->update($request->mappedAttributes());
 return new PaymentResource($payment);
 }
 return $this->notAuthorized('You are not authorized to replace that resource.');
 }
 /**
 * PATCH /api/v1/payments/{payment}
 * The admin may change anything (e.g. verify the payment);
 * a client may fix their own payment while it is still pending.
 */
 public function update(UpdatePaymentRequest $request, Payment $payment)
 {
 if ($this->isAble('update', $payment)) {
 $payment->update($request->mappedAttributes());
 return new PaymentResource($payment);
 }
 return $this->notAuthorized('You are not authorized to update that resource.');
 }
 /**
 * DELETE /api/v1/payments/{payment}
 */
 public function destroy(Payment $payment)
 {
 if ($this->isAble('delete', $payment)) {
 $payment->delete();
 return $this->ok('Payment successfully deleted');
 }
 return $this->notAuthorized('You are not authorized to delete that resource.');
 }
}