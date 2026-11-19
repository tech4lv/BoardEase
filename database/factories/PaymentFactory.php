<?php
namespace Database\Factories;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;
/**
* Builds fake Payment rows for seeding and testing.
*
* @extends Factory<\App\Models\Payment>
*/
class PaymentFactory extends Factory
{
 public function definition(): array
 {
 $method = fake()->randomElement(['cash', 'gcash', 'bank_transfer']);
 return [
 'booking_id' => Booking::factory(),
 'amount' => fake()->randomElement([2500, 3000, 3500, 4000, 4500]),
 'method' => $method,
 'reference_number' => $method === 'cash' ? null : strtoupper(fake()->bothify('??
########')),
 'paid_on' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
 'status' => fake()->randomElement(['pending', 'verified', 'rejected']),
 ];
 }
}