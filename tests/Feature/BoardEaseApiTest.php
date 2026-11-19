<?php
namespace Tests\Feature;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;
/**
* End-to-end tests of the BoardEase API for both roles: admin and client (tenant).
*/
class BoardEaseApiTest extends TestCase
{
 use RefreshDatabase;
 private User $admin;
 private User $client;
 private User $otherClient;
 private Room $room;
 protected function setUp(): void
 {
 parent::setUp();
 $this->admin = User::factory()->create(['is_admin' => true]);
 $this->client = User::factory()->create();
 $this->otherClient = User::factory()->create();
 $this->room = Room::factory()->create(['status' => 'available']);
 }
 /**
 * Sends a JSON request with the user's JWT (or without a token when $user is null).
 */
 private function api(?User $user, string $method, string $uri, array $data = []):
TestResponse
 {
 // Forget the user of the previous request so every request is authenticated from its own token
 $this->app['auth']->forgetGuards();
 $this->app['tymon.jwt']->unsetToken();
 $headers = $user ? ['Authorization' => 'Bearer ' . JWTAuth::fromUser($user)] : [];
 return $this->json($method, '/api/v1/' . $uri, $data, $headers);
 }
 private function bookingBody(int $tenantId, int $roomId, string $status = 'pending'):
array
 {
 return ['data' => [
 'attributes' => ['moveInDate' => '2026-12-01', 'notes' => 'Moving in next month',
'status' => $status],
 'relationships' => [
 'tenant' => ['data' => ['id' => $tenantId]],
 'room' => ['data' => ['id' => $roomId]],
 ],
 ]];
 }
 private function paymentBody(int $bookingId, array $attributes = []): array
 {
 return ['data' => [
 'attributes' => array_merge(
 ['amount' => 3500, 'method' => 'gcash', 'referenceNumber' => 'GC123456',
'paidOn' => now()->toDateString()],
 $attributes
 ),
 'relationships' => ['booking' => ['data' => ['id' => $bookingId]]],
 ]];
 }
 public function test_a_client_can_register_log_in_and_see_their_profile(): void
 {
 $this->api(null, 'POST', 'auth/register', [
 'name' => 'Maria Santos',
 'email' => 'maria@example.com',
 'password' => 'secret123',
 'password_confirmation' => 'secret123',
 ])->assertOk()->assertJsonStructure(['data' => ['access_token', 'token_type',
'expires_in']]);
 $this->assertFalse(User::where('email', 'maria@example.com')->first()->is_admin);
 $token = $this->api(null, 'POST', 'auth/login', ['email' => 'maria@example.com',
'password' => 'secret123'])
 ->assertOk()->json('data.access_token');
 $this->app['auth']->forgetGuards();
 $this->app['tymon.jwt']->unsetToken();
 $this->getJson('/api/v1/auth/me', ['Authorization' => 'Bearer ' . $token])
 ->assertOk()->assertJsonPath('data.email', 'maria@example.com');
 $this->api(null, 'POST', 'auth/login', ['email' => 'maria@example.com', 'password' =>
'wrong'])
 ->assertUnauthorized();
 }
 public function test_a_client_only_sees_their_own_bookings_and_the_admin_sees_all(): void
 {
 Booking::factory(2)->for($this->client, 'tenant')->for($this->room)->create();
 Booking::factory(3)->for($this->otherClient, 'tenant')->for($this->room)->create();
 $this->api($this->client, 'GET', 'bookings')->assertOk()->assertJsonPath('meta.total',
2);
 $this->api($this->admin, 'GET', 'bookings')->assertOk()->assertJsonPath('meta.total',
5);
 $othersBooking = Booking::where('user_id', $this->otherClient->id)->first();
 $this->api($this->client, 'GET', 'bookings/' . $othersBooking->id)->assertForbidden();
 }
 public function test_client_booking_crud_is_limited_to_their_own_bookings(): void
 {
 // Create: only for themselves, only as pending
 $id = $this->api($this->client, 'POST', 'bookings', $this->bookingBody($this->client->id, $this->room->id))
 ->assertCreated()->assertJsonPath('data.attributes.status', 'pending')->json('data.id');
 $this->api($this->client, 'POST', 'bookings', $this->bookingBody($this->otherClient->id, $this->room->id))
 ->assertUnprocessable();
 $this->api($this->client, 'POST', 'bookings', $this->bookingBody($this->client->id,
$this->room->id, 'approved'))
 ->assertUnprocessable();
 // Update: may cancel, may not approve, may not replace (PUT is admin only)
 $this->api($this->client, 'PATCH', "bookings/$id", ['data' => ['attributes' =>
['status' => 'approved']]])
 ->assertUnprocessable();
 $this->api($this->client, 'PATCH', "bookings/$id", ['data' => ['attributes' =>
['status' => 'cancelled']]])
 ->assertOk()->assertJsonPath('data.attributes.status', 'cancelled');
 $this->api($this->client, 'PUT', "bookings/$id", $this->bookingBody($this->client->id,
$this->room->id))
 ->assertForbidden();
 // Someone else's booking is off limits
 $other = Booking::factory()->for($this->otherClient, 'tenant')->for($this->room)->create();
 $this->api($this->client, 'PATCH', "bookings/{$other->id}", ['data' => ['attributes'
=> ['notes' => 'x']]])
 ->assertForbidden();
 $this->api($this->client, 'DELETE', "bookings/{$other->id}")->assertForbidden();
 // Delete own booking
 $this->api($this->client, 'DELETE', "bookings/$id")->assertOk();
 $this->assertDatabaseMissing('bookings', ['id' => $id]);
 }
 public function test_the_admin_can_manage_any_booking(): void
 {
 $id = $this->api($this->admin, 'POST', 'bookings', $this->bookingBody($this->client->id, $this->room->id, 'approved'))
 ->assertCreated()->json('data.id');
 $this->api($this->admin, 'PATCH', "bookings/$id", ['data' => ['attributes' =>
['status' => 'rejected']]])
 ->assertOk()->assertJsonPath('data.attributes.status', 'rejected');
 $this->api($this->admin, 'PUT', "bookings/$id", $this->bookingBody($this->otherClient->id, $this->room->id, 'approved'))
 ->assertOk()->assertJsonPath('data.relationships.tenant.data.id', $this->otherClient->id);
 $this->api($this->admin, 'DELETE', "bookings/$id")->assertOk();
 }
 public function test_nested_user_bookings_are_scoped_to_the_user(): void
 {
 $this->api($this->client, 'POST', "users/{$this->client->id}/bookings", $this->bookingBody($this->client->id, $this->room->id))
 ->assertCreated();
 $this->api($this->client, 'GET', "users/{$this->otherClient->id}/bookings")->assertForbidden();
 $this->api($this->admin, 'GET', "users/{$this->client->id}/bookings")->assertOk()->assertJsonPath('meta.total', 1);
 }
 public function test_only_the_admin_can_manage_rooms(): void
 {
 $body = ['data' => ['attributes' => ['roomNumber' => 'A-101', 'type' => 'single',
'capacity' => 1, 'monthlyRate' => 3500]]];
 $this->api($this->client, 'GET', 'rooms')->assertOk();
 $this->api($this->client, 'POST', 'rooms', $body)->assertForbidden();
 $id = $this->api($this->admin, 'POST', 'rooms', $body)->assertCreated()->json('data.id');
 $this->api($this->admin, 'PATCH', "rooms/$id", ['data' => ['attributes' => ['status'
=> 'maintenance']]])
 ->assertOk()->assertJsonPath('data.attributes.status', 'maintenance');
 $this->api($this->client, 'DELETE', "rooms/$id")->assertForbidden();
 $this->api($this->admin, 'DELETE', "rooms/$id")->assertOk();
 // A room with bookings cannot be deleted
 Booking::factory()->for($this->client, 'tenant')->for($this->room)->create();
 $this->api($this->admin, 'DELETE', "rooms/{$this->room->id}")->assertStatus(409);
 }
 public function test_payments_follow_the_client_and_admin_rules(): void
 {
 $booking = Booking::factory()->for($this->client, 'tenant')->for($this->room)->create(['status' => 'approved']);
 $othersBooking = Booking::factory()->for($this->otherClient, 'tenant')->for($this->room)->create();
 // Client submits a payment for their own booking only
 $id = $this->api($this->client, 'POST', 'payments', $this->paymentBody($booking->id))
 ->assertCreated()->assertJsonPath('data.attributes.status', 'pending')->json('data.id');
 $this->api($this->client, 'POST', 'payments', $this->paymentBody($othersBooking->id))->assertUnprocessable();
 // Client may fix a pending payment but not verify it
 $this->api($this->client, 'PATCH', "payments/$id", ['data' => ['attributes' =>
['amount' => 4000]]])->assertOk();
 $this->api($this->client, 'PATCH', "payments/$id", ['data' => ['attributes' =>
['status' => 'verified']]])
 ->assertUnprocessable();
 // Admin verifies; afterwards the client can no longer edit or delete it
 $this->api($this->admin, 'PATCH', "payments/$id", ['data' => ['attributes' =>
['status' => 'verified']]])
 ->assertOk()->assertJsonPath('data.attributes.status', 'verified');
 $this->api($this->client, 'PATCH', "payments/$id", ['data' => ['attributes' =>
['amount' => 1]]])->assertForbidden();
 $this->api($this->client, 'DELETE', "payments/$id")->assertForbidden();
 // Each side sees the right list
 Payment::factory()->for($othersBooking)->create();
 $this->api($this->client, 'GET', 'payments')->assertJsonPath('meta.total', 1);
$this->api($this->admin, 'GET', 'payments')->assertJsonPath('meta.total', 2);
 $this->api($this->admin, 'DELETE', "payments/$id")->assertOk();
 }
 public function test_only_the_admin_can_manage_users(): void
 {
 $this->api($this->client, 'GET', 'users')->assertForbidden();
 $id = $this->api($this->admin, 'POST', 'users', ['data' => ['attributes' => [
 'name' => 'New Tenant', 'email' => 'new@example.com', 'isAdmin' => false,
'password' => 'secret123',
 ]]])->assertCreated()->json('data.id');
 $this->api($this->admin, 'PATCH', "users/$id", ['data' => ['attributes' => ['name' =>
'Renamed']]])
 ->assertOk()->assertJsonPath('data.attributes.name', 'Renamed');
 $this->api($this->client, 'DELETE', "users/$id")->assertForbidden();
 $this->api($this->admin, 'DELETE', "users/$id")->assertOk();
 }
 public function test_errors_use_one_json_format(): void
 {
 $this->api(null, 'GET', 'bookings')
 ->assertUnauthorized()->assertJsonPath('errors.0.status', 401);
 $this->api($this->admin, 'GET', 'bookings/9999')
 ->assertNotFound()->assertJsonPath('errors.0.source', Booking::class);
 $this->api($this->admin, 'POST', 'bookings', ['data' => ['attributes' => []]])
 ->assertUnprocessable()->assertJsonPath('errors.0.status', 422);
 }
}