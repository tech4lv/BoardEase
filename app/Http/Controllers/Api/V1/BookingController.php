<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\BookingFilter;
use App\Http\Requests\Api\V1\ReplaceBookingRequest;
use App\Http\Requests\Api\V1\StoreBookingRequest;
use App\Http\Requests\Api\V1\UpdateBookingRequest;
use App\Http\Resources\V1\BookingResource;
use App\Models\Booking;

class BookingController extends APIController
{
    /**
     * GET /api/v1/bookings
     * Applies the filters from the URL (?status=pending, ?room=3, ?include=tenant ...)
     */

    public function index(BookingFilter $filters)
    {
        return BookingResource::collection(
            Booking::filter($filters)->paginate()
        );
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
 * and answers 404 by itself when it does not exist.
 */
 public function show(Booking $booking)
 {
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
