<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Booking;
class BookingController extends Controller
{
 /**
 * GET /api/v1/bookings
 * Returns every booking (pagination and filters come in later steps).
 */
 public function index()
 {
 return Booking::all();
 }
}
