<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
/**
* Builds fake Room rows for seeding and testing.
*
* @extends Factory<\App\Models\Room>
*/
class RoomFactory extends Factory
{
 public function definition(): array
 {
 $type = fake()->randomElement(['single', 'double', 'shared']);
 return [
 // R-100 to R-999, never repeated
 'room_number' => 'R-' . fake()->unique()->numberBetween(100, 999),
 'type' => $type,
 'capacity' => match ($type) {
 'single' => 1,
 'double' => 2,
 'shared' => fake()->numberBetween(3, 6),
 },
 'monthly_rate' => fake()->randomElement([2500, 3000, 3500, 4000, 4500, 5000]),
 'status' => fake()->randomElement(['available', 'occupied', 'maintenance']),
 'description' => fake()->sentence(),
 ];
 }
}