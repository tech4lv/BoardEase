<?php
namespace Database\Factories;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
/**
* Builds fake Booking rows for seeding and testing.
*
* @extends Factory<\App\Models\Booking>
*/
class BookingFactory extends Factory
{
 public function definition(): array
 {
 return [
 // Creates a user and a room unless they are supplied (see recycle() in theseeder)
 'user_id' => User::factory(),
 'room_id' => Room::factory(),
 'move_in_date' => fake()->dateTimeBetween('-3 months', '+2 months')->format('Y-m-d'),
 'notes' => fake()->sentence(),
 'status' => fake()->randomElement(['pending', 'approved', 'rejected',
'cancelled']),
 ];
 }
}