<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Filters\V1\BookingFilter;
use App\Http\Requests\Api\V1\ReplaceBookingRequest;
use App\Http\Requests\Api\V1\StoreBookingRequest;
use App\Http\Requests\Api\V1\UpdateBookingRequest;
use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;
use App\Permissions\V1\Abilities;
/**
* @group Bookings
*
* Room bookings. The admin manages every booking; a client (tenant) creates, views, updates
(cancel) and deletes only their own.
*/
class BookingController extends APIController
{
 /**
 * List bookings
 *
 * GET /api/v1/bookings
 * Applies the filters from the URL (?status=pending, ?room=3, ?include=tenant ...)
 *
 * @queryParam status string Filter by status (pending, approved, rejected, cancelled).
Use a comma for several. Example: pending,approved
 * @queryParam room string Filter by room id. Use a comma for several. Example: 3
 * @queryParam moveInDate string A date, or a range as from,to. Example: 2026-01-01,2026-
12-31
 * @queryParam sort string Sort by status, moveInDate, createdAt or updatedAt. Prefix with
- for descending. Example: -moveInDate
 * @queryParam include string Include related data: tenant, room. Example: tenant,room
 * @queryParam page integer The page number. Example: 1
 */
 public function index(BookingFilter $filters)
 {
 $query = Booking::filter($filters);
 // Clients without the broad view ability only see their own bookings
 if (! request()->user()->tokenCan(Abilities::ViewBooking)) {
 $query->where('user_id', request()->user()->id);
 }
 return BookingResource::collection($query->paginate());
 }
 /**
 * POST /api/v1/bookings
 * Creates a booking from the validated JSON:API body (201 Created).
 */
 public function store(StoreBookingRequest $request)
 {
 // Ask BookingPolicy::store() (checks the ability stored in the token)
 if ($this->isAble('store', Booking::class)) {
 return new BookingResource(
 Booking::create($request->mappedAttributes())
 );
 }
 return $this->notAuthorized('You are not authorized to create that resource.');
 }
 /**
 * GET /api/v1/bookings/{booking}
 * Returns one booking. ?include=tenant,room loads the related data.
 */
 public function show(Booking $booking)
 {
 // Ask BookingPolicy::view(): the admin sees any booking, a client only their own
 if (! $this->isAble('view', $booking)) {
 return $this->notAuthorized('You are not authorized to view that resource.');
 }
 if ($this->include('tenant')) {
 $booking->load('tenant');
 }
 if ($this->include('room')) {
 $booking->load('room');
 }
 return new BookingResource($booking);
 }
 /**
 * DELETE /api/v1/bookings/{booking}
 * Deletes the booking. A missing booking returns 404 automatically.
 */
 public function destroy(Booking $booking)
 {
 // Ask BookingPolicy::delete()
 if ($this->isAble('delete', $booking)) {
 $booking->delete();
 return $this->ok('Booking successfully deleted');
 }
 return $this->notAuthorized('You are not authorized to delete that resource.');
 }
 /**
 * PUT /api/v1/bookings/{booking}
 * Replaces the whole booking: every field must be sent.
 */
 public function replace(ReplaceBookingRequest $request, Booking $booking)
 {
 // Ask BookingPolicy::replace()
 if ($this->isAble('replace', $booking)) {
 $booking->update($request->mappedAttributes());
 return new BookingResource($booking);
 }
 return $this->notAuthorized('You are not authorized to replace that resource.');
 }
 /**
 * PATCH /api/v1/bookings/{booking}
 * Updates only the fields that were sent.
 */
 public function update(UpdateBookingRequest $request, Booking $booking)
 {
 // Ask BookingPolicy::update()
 if ($this->isAble('update', $booking)) {
 $booking->update($request->mappedAttributes());
 return new BookingResource($booking);
 }
 return $this->notAuthorized('You are not authorized to update that resource.');
 }
}