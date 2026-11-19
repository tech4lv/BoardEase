<?php
namespace Database\Seeders;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
 /**
 * Seed the application's database.
 */
 public function run(): void
 {
 // 10 fake tenants (clients)
 $users = User::factory(10)->create();
 // 15 fake rooms
 $rooms = Room::factory(15)->create();
 // 40 fake bookings spread across those tenants and rooms
 Booking::factory(40)
 ->recycle($users)
 ->recycle($rooms)
 ->create();
 // The boarding house admin account used to test the admin abilities
 User::create([
 'name' => 'BoardEase Admin',
 'email' => 'admin@boardease.com',
 'password' => bcrypt('password'),
 'is_admin' => true,
 ]);
 // A known client (tenant) account for testing, with 3 bookings of their own
 $client = User::create([
 'name' => 'Juan Dela Cruz',
 'email' => 'client@boardease.com',
 'password' => bcrypt('password'),
 ]);
 $clientBookings = Booking::factory(3)
 ->for($client, 'tenant')
 ->recycle($rooms)
 ->create(['status' => 'approved']);
 // 30 fake payments for the fake bookings, plus 2 for each of Juan's bookings
 Payment::factory(30)
 ->recycle(Booking::where('user_id', '!=', $client->id)->get())
 ->create();
 foreach ($clientBookings as $booking) {
 Payment::factory(2)->for($booking)->create();
 }
 }
}